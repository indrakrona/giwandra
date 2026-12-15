<section class="section" id="contact-form">
    <div class="container split">
        <div class="stack" style="gap: 28px">
            <div class="stack" style="gap: 8px"><span class="eyebrow">Email</span><a class="h3" href="mailto:{{ $site['email'] }}" style="text-decoration: none">{{ $site['email'] }}</a></div>
            @if ($site['phone'])<div class="stack" style="gap: 8px"><span class="eyebrow">Phone</span><span class="h3">{{ $site['phone'] }}</span></div>@endif
            <div class="stack" style="gap: 8px"><span class="eyebrow">Office</span><span style="white-space: pre-line"><strong>{{ $site['legal_name'] }}</strong>
{{ $site['address'] }}</span></div>
            @if (!empty($data['image']))
                <div class="photo" style="aspect-ratio: 4 / 3; margin-top: 8px"><img src="{{ media_url($data['image']) }}" alt="" loading="lazy"></div>
            @endif
        </div>
        <div>
            @if (session('sent'))
                <p class="notice" role="status" style="margin-bottom: 24px">{{ $data['success'] ?? 'Thank you. Your message has reached us.' }}</p>
            @endif
            <form class="form" method="post" action="{{ route('contact.send') }}" novalidate>
                @csrf
                <div class="grid grid--2">
                    <div class="field">
                        <label for="name">Name</label>
                        <input id="name" name="name" autocomplete="name" value="{{ old('name') }}" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')<span class="field__error" id="name-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')<span class="field__error" id="email-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="grid grid--2">
                    <div class="field">
                        <label for="company">Company <span class="muted">(optional)</span></label>
                        <input id="company" name="company" autocomplete="organization" value="{{ old('company') }}">
                    </div>
                    <div class="field">
                        <label for="topic">I am a</label>
                        <select id="topic" name="topic">
                            @foreach (['founder' => 'Founder raising capital', 'investor' => 'Investor or co-investor', 'partner' => 'Potential partner', 'media' => 'Journalist or media', 'other' => 'Something else'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('topic') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')<span class="field__error" id="message-error">{{ $message }}</span>@enderror
                </div>
                <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                <p class="caption" style="margin: 0">We use your details only to reply to you. See our <a href="{{ url('privacy-policy') }}">Privacy Policy</a>.</p>
                <div><button class="btn btn--primary" type="submit">Send message <span aria-hidden="true">→</span></button></div>
            </form>
        </div>
    </div>
</section>
