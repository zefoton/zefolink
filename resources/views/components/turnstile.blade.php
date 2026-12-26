@props(['action' => 'turnstile-spin-v2'])

@if (\App\Support\SiteSettings::turnstileEnabled() && \App\Support\SiteSettings::turnstileSiteKey())
    <div class="cf-turnstile" data-sitekey="{{ \App\Support\SiteSettings::turnstileSiteKey() }}" data-action="{{ $action }}" data-theme="dark"></div>
@endif
