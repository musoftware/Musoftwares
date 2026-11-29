{{-- Cookie banner for Blade pages. The React twin is resources/js/Components/Privacy/CookieBanner.tsx;
     keep both the same. It only asks about optional analytics and ad cookies: reading the site needs
     nothing else. It is not a modal, so the page stays usable and nothing is dimmed or locked. --}}
@php
    $cookieChoice = app(\App\Services\Privacy\ConsentAuditService::class)->resolveRequestConsentState(request())['cookiesTracking'];
    $trackingConfig = \App\Support\PrivacySettings::trackingConfig();
    $choiceButton = 'inline-flex min-h-[40px] items-center justify-center rounded-lg border border-black/15 bg-white px-4 text-[14px] font-semibold text-[#1d1d1f] transition hover:bg-[#f5f5f7] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071e3] disabled:opacity-50 cursor-pointer';
    $acceptButton = 'inline-flex min-h-[40px] items-center justify-center rounded-lg px-5 text-[14px] font-semibold text-white transition hover:bg-[#0077ed] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0071e3] disabled:opacity-50 cursor-pointer';
@endphp

<section id="cookie-banner" tabindex="-1" aria-labelledby="cookie-banner-title" aria-describedby="cookie-banner-description"
    @class([
        'fixed inset-x-0 bottom-0 z-[99990] w-full max-h-[85vh] overflow-y-auto border-t border-black/10 bg-white/95 text-[#1d1d1f] backdrop-blur-md shadow-[0_-4px_24px_rgba(0,0,0,0.08)] focus:outline-none',
        'hidden' => $cookieChoice !== 'unset',
    ])>
    <div class="mx-auto max-w-[1240px] px-4 py-4 sm:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between lg:gap-10">
            <div class="min-w-0">
                <h2 id="cookie-banner-title" class="text-[15px] font-semibold">{{ __('privacy_compliance.gate_title') }}</h2>
                <p id="cookie-banner-description" class="mt-1 text-[13px] leading-relaxed text-[#6e6e73]">
                    {{ __('privacy_compliance.gate_description') }}
                    <a href="/cookie-policy" class="font-medium text-[#1d1d1f] underline underline-offset-2 hover:text-[#0071e3]">{{ __('privacy_compliance.read_cookies') }}</a>
                    <span aria-hidden="true" class="text-[#c7c7cc]">&middot;</span>
                    <a href="/privacy-policy" class="font-medium text-[#1d1d1f] underline underline-offset-2 hover:text-[#0071e3]">{{ __('privacy_compliance.read_privacy_policy') }}</a>
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <button type="button" data-cookie-action="customize" aria-expanded="false" aria-controls="cookie-banner-panel" class="{{ $choiceButton }}">{{ __('privacy_compliance.gate_customize_btn') }}</button>
                <button type="button" data-cookie-action="necessary" class="{{ $choiceButton }}">{{ __('privacy_compliance.gate_reject_tracking_btn') }}</button>
                <button type="button" data-cookie-action="all" style="background-color: #0071e3;" class="{{ $acceptButton }}">{{ __('privacy_compliance.gate_accept_all_btn') }}</button>
                <button type="button" data-cookie-action="close" class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-lg text-[#6e6e73] hover:bg-[#f5f5f7] hover:text-[#1d1d1f] cursor-pointer" aria-label="{{ __('privacy_compliance.gate_close_btn') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>

        <div id="cookie-banner-panel" class="mt-4 hidden border-t border-black/[0.06] pt-4">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-lg bg-[#f5f5f7] p-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[14px] font-semibold">{{ __('privacy_compliance.gate_necessary_title') }}</span>
                        <span class="text-[12px] font-medium text-[#6e6e73]">{{ __('privacy_compliance.gate_always_on') }}</span>
                    </div>
                    <p class="mt-1 text-[13px] leading-relaxed text-[#6e6e73]">{{ __('privacy_compliance.gate_necessary_desc') }}</p>
                </div>
                <label for="cookie-banner-tracking" class="flex cursor-pointer items-start gap-3 rounded-lg bg-[#f5f5f7] p-4">
                    <input id="cookie-banner-tracking" type="checkbox" class="mt-0.5 h-5 w-5 shrink-0 cursor-pointer rounded border-black/25 text-[#1d1d1f] focus:ring-[#0071e3]">
                    <span>
                        <span class="block text-[14px] font-semibold">{{ __('privacy_compliance.gate_tracking_title') }}</span>
                        <span class="mt-1 block text-[13px] leading-relaxed text-[#6e6e73]">{{ __('privacy_compliance.gate_tracking_desc') }}</span>
                    </span>
                </label>
            </div>
            <button type="button" data-cookie-action="save" class="mt-3 w-full sm:w-auto {{ $choiceButton }}">{{ __('privacy_compliance.gate_save_btn') }}</button>
        </div>

        <p id="cookie-banner-error" role="status" class="mt-3 hidden text-[13px] text-[#d70015]">{{ __('privacy_compliance.gate_save_failed') }}</p>
        <p class="mt-3 text-[11px] text-[#86868b]">{{ __('privacy_compliance.gate_badge') }}</p>
    </div>
</section>

<script>
    (function () {
        var config = @json($trackingConfig);
        var choice = @json($cookieChoice);
        var saveUrl = @json(route('privacy.consent.gate'));

        if (choice === 'granted' && window.__musoftwareLoadTrackers) window.__musoftwareLoadTrackers(config);

        document.addEventListener('DOMContentLoaded', function () {
            var banner = document.getElementById('cookie-banner');
            if (!banner) return;
            var panel = document.getElementById('cookie-banner-panel');
            var trackingBox = document.getElementById('cookie-banner-tracking');
            var error = document.getElementById('cookie-banner-error');
            var closeButton = banner.querySelector('[data-cookie-action="close"]');
            var customizeButton = banner.querySelector('[data-cookie-action="customize"]');
            var opener = null;

            function setBusy(busy) {
                banner.querySelectorAll('button').forEach(function (button) { button.disabled = busy; });
            }

            function hide() {
                banner.classList.add('hidden');
                if (opener && document.body.contains(opener)) opener.focus();
                opener = null;
            }

            function applyChoice(allow) {
                var wasLoaded = Boolean(window.__musoftwareTrackersLoaded);
                choice = allow ? 'granted' : 'withdrawn';
                if (allow && window.__musoftwareLoadTrackers) window.__musoftwareLoadTrackers(config);
                if (!allow && window.__musoftwareRevokeTrackers) window.__musoftwareRevokeTrackers();
                // Scripts that already ran cannot be unloaded; a reload starts the page without them.
                if (!allow && wasLoaded) window.location.reload();
            }

            function save(allow) {
                setBusy(true);
                error.classList.add('hidden');
                var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
                fetch(saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ cookies_tracking: allow })
                }).then(function (response) {
                    if (!response.ok) throw new Error('cookie choice not saved');
                    applyChoice(allow);
                    hide();
                }).catch(function () {
                    error.classList.remove('hidden');
                }).finally(function () {
                    setBusy(false);
                });
            }

            function togglePanel() {
                var open = panel.classList.toggle('hidden') === false;
                customizeButton.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) trackingBox.focus();
            }

            var actions = {
                necessary: function () { save(false); },
                all: function () { save(true); },
                save: function () { save(trackingBox.checked); },
                customize: togglePanel,
                close: hide
            };

            banner.addEventListener('click', function (event) {
                var button = event.target.closest('[data-cookie-action]');
                if (button && actions[button.dataset.cookieAction]) actions[button.dataset.cookieAction]();
            });

            banner.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && opener) hide();
            });

            window.addEventListener('open-privacy-consent-gate', function () {
                opener = document.activeElement;
                trackingBox.checked = choice === 'granted';
                error.classList.add('hidden');
                closeButton.classList.remove('hidden');
                closeButton.classList.add('inline-flex');
                banner.classList.remove('hidden');
                banner.focus();
            });
        });
    })();
</script>
