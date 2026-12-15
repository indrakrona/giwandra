<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use App\Support\Cards;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SiteController extends Controller
{
    /** Any page built in the CMS page builder. */
    public function page(?string $slug = null): View
    {
        $slug = $slug ?: 'home';
        $page = Page::where('slug', $slug)->first();
        abort_if(! $page || (! $page->is_published && ! auth()->check()), 404);

        return view('pages.page', ['page' => $page, 'blocks' => $page->blocks ?? []]);
    }

    public function company(string $slug): View
    {
        $company = Company::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $others = Company::published()->where('id', '!=', $company->id)->take(3)->get()->map(fn ($c) => Cards::company($c))->all();

        return view('pages.company', compact('company', 'others'));
    }

    public function insight(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $more = Post::published()->where('id', '!=', $post->id)->take(2)->get()->map(fn ($p) => Cards::post($p))->all();

        return view('pages.insight', compact('post', 'more'));
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'topic' => ['required', 'in:founder,investor,partner,media,other'],
            'message' => ['required', 'string', 'max:4000'],
            'website' => ['prohibited'], // honeypot
        ]);
        unset($data['website']);

        $message = ContactMessage::create($data);

        if ($to = Setting::get('notify_email')) {
            try {
                Mail::raw(
                    "New message from the Giwandra Capital website\n\nName: {$message->name}\nEmail: {$message->email}\nCompany: {$message->company}\nTopic: {$message->topic}\n\n{$message->message}",
                    fn ($m) => $m->to($to)->replyTo($message->email, $message->name)->subject('Website enquiry: '.$message->name)
                );
            } catch (\Throwable $e) {
                Log::warning('Contact notification email failed', ['error' => $e->getMessage()]);
            }
        }

        if ($hook = Setting::get('webhook_url')) {
            try {
                Http::timeout(5)->post($hook, ['event' => 'contact_message'] + $message->only(['id', 'name', 'email', 'company', 'topic', 'message', 'created_at']));
            } catch (\Throwable $e) {
                Log::warning('Contact webhook failed', ['error' => $e->getMessage()]);
            }
        }

        return redirect(url('contact').'#contact-form')->with('sent', true);
    }
}
