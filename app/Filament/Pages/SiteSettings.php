<?php

namespace App\Filament\Pages;

use App\Cms\MediaPicker;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?string $slug = 'settings';

    public ?array $data = [];

    /** Every setting key with its default. */
    public static function defaults(): array
    {
        return [
            // Company
            'site_name' => 'Giwandra Capital',
            'tagline' => 'Shared ground. Rising together.',
            'legal_name' => 'PT Giwandra Capital International',
            'email' => 'hello@giwandra.com',
            'phone' => '',
            'address' => "The Plaza Office Tower, Level 7\nJl. M.H. Thamrin Kav. 28–30\nJakarta Pusat 10350, Indonesia",
            'linkedin' => '',
            'instagram' => '',
            'footer_text' => 'An Indonesian investment holding company building the businesses of the next economy.',
            // SEO
            'seo_title_suffix' => ' | Giwandra Capital',
            'seo_description' => 'Giwandra Capital is an Indonesian investment holding company backing founders in technology, creative industries and the green economy.',
            'og_image' => 'images/photos/jakarta-skyline.jpg',
            'google_verification' => '',
            'bing_verification' => '',
            'allow_indexing' => true,
            'allow_ai_crawlers' => true,
            'llms_summary' => '',
            // Analytics and pixels
            'analytics_builtin' => true,
            'ga4_id' => '',
            'gtm_id' => '',
            'meta_pixel_id' => '',
            'linkedin_partner_id' => '',
            'tiktok_pixel_id' => '',
            'clarity_id' => '',
            'head_scripts' => '',
            'body_scripts' => '',
            // Cookie banner
            'cookie_banner' => true,
            'cookie_title' => 'Your privacy',
            'cookie_text' => 'We use necessary cookies to run this site. With your permission we also use analytics and marketing cookies to understand visits and measure our campaigns.',
            // Contact form
            'notify_email' => '',
            'webhook_url' => '',
        ];
    }

    public function mount(): void
    {
        $this->form->fill(array_merge(static::defaults(), array_filter(Setting::all_(), fn ($v) => $v !== null)));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('settings')->persistTabInQueryString()->tabs([
                Tab::make('Company')->icon('heroicon-o-building-office-2')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('site_name')->required(),
                        TextInput::make('tagline'),
                        TextInput::make('legal_name')->label('Legal name'),
                        TextInput::make('email')->email(),
                        TextInput::make('phone'),
                        Textarea::make('address')->rows(3),
                        TextInput::make('linkedin')->label('LinkedIn URL')->url(),
                        TextInput::make('instagram')->label('Instagram URL')->url(),
                    ]),
                    Textarea::make('footer_text')->label('Footer description')->rows(2),
                ]),
                Tab::make('Search and AI')->icon('heroicon-o-magnifying-glass')->schema([
                    Section::make('Defaults')->schema([
                        Grid::make(2)->schema([
                            TextInput::make('seo_title_suffix')->label('Title suffix')->helperText('Added after every page title.'),
                            MediaPicker::make('og_image', 'Default share image'),
                        ]),
                        Textarea::make('seo_description')->label('Default description')->rows(2)->maxLength(320),
                    ]),
                    Section::make('Search engines')->schema([
                        Grid::make(2)->schema([
                            TextInput::make('google_verification')->label('Google Search Console code')->helperText('Only the content="…" value of the meta tag.'),
                            TextInput::make('bing_verification')->label('Bing Webmaster code'),
                        ]),
                        Toggle::make('allow_indexing')->label('Allow search engines to index the site')->helperText('Turn off while the site is in staging.'),
                    ]),
                    Section::make('AI answer engines (GEO)')->description('Helps ChatGPT, Perplexity, Gemini and Claude describe Giwandra accurately. The site publishes /llms.txt and structured data automatically.')->schema([
                        Toggle::make('allow_ai_crawlers')->label('Allow AI crawlers (GPTBot, ClaudeBot, PerplexityBot, Google-Extended)'),
                        Textarea::make('llms_summary')->label('Summary for AI engines')->rows(4)->helperText('A short factual paragraph about Giwandra. Leave empty to use the default description.'),
                    ]),
                ]),
                Tab::make('Analytics and pixels')->icon('heroicon-o-chart-bar-square')->schema([
                    Text::make('Third-party tags load only after the visitor accepts the matching cookie category. Built-in analytics are cookieless and always on.'),
                    Toggle::make('analytics_builtin')->label('Built-in analytics (no cookies, shown on the dashboard)'),
                    Section::make('Analytics')->schema([
                        Grid::make(3)->schema([
                            TextInput::make('ga4_id')->label('Google Analytics 4')->placeholder('G-XXXXXXXXXX')->regex('/^G-[A-Z0-9]+$/'),
                            TextInput::make('gtm_id')->label('Google Tag Manager')->placeholder('GTM-XXXXXXX')->regex('/^GTM-[A-Z0-9]+$/'),
                            TextInput::make('clarity_id')->label('Microsoft Clarity')->placeholder('abcd1234ef')->alphaNum(),
                        ]),
                    ]),
                    Section::make('Marketing pixels')->schema([
                        Grid::make(3)->schema([
                            TextInput::make('meta_pixel_id')->label('Meta (Facebook) Pixel')->placeholder('123456789012345')->numeric(),
                            TextInput::make('linkedin_partner_id')->label('LinkedIn Insight Tag')->placeholder('1234567')->numeric(),
                            TextInput::make('tiktok_pixel_id')->label('TikTok Pixel')->placeholder('CXXXXXXXXXXXXXXXXXXX')->alphaNum(),
                        ]),
                    ]),
                    Section::make('Custom code')->description('For any other tool. These load only after the visitor accepts marketing cookies.')->collapsed()->collapsible()->schema([
                        CodeEditor::make('head_scripts')->label('Before </head>'),
                        CodeEditor::make('body_scripts')->label('Before </body>'),
                    ]),
                ]),
                Tab::make('Cookie banner')->icon('heroicon-o-shield-check')->schema([
                    Toggle::make('cookie_banner')->label('Show the cookie banner'),
                    TextInput::make('cookie_title')->label('Banner title'),
                    Textarea::make('cookie_text')->label('Banner text')->rows(3),
                    Text::make('The banner links to the Cookie Policy and Privacy Policy pages, which you can edit under Pages.'),
                ]),
                Tab::make('Contact form')->icon('heroicon-o-envelope')->schema([
                    TextInput::make('notify_email')->label('Email new messages to')->email()->helperText('Needs mail settings (MAIL_*) in the server .env.'),
                    TextInput::make('webhook_url')->label('Send new messages to a webhook')->url()->helperText('For Zapier, Make, n8n, Slack or a CRM. Receives JSON.'),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        Setting::put(array_intersect_key($data, static::defaults()));
        Notification::make()->title('Settings saved')->success()->send();
    }
}
