@props(['action' => 'turnstile-spin-v2'])

@if (config('turnstile.enabled') && config('turnstile.site_key'))
    <div class="cf-turnstile" data-sitekey="{{ config('turnstile.site_key') }}" data-action="{{ $action }}"></div>
@endif
