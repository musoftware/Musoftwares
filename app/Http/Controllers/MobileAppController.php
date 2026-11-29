<?php

namespace App\Http\Controllers;

use App\Services\MobileSignIn;
use App\Support\PageSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The website's side of the phone app: the download page and "sign the app in". */
class MobileAppController extends Controller
{
    private const CHALLENGE_RULE = ['required', 'string', 'regex:/^[A-Za-z0-9_-]{43}$/'];

    public function download(): View
    {
        $apk = (string) config('mobile_app.android_apk');
        $path = public_path($apk);
        $hasApk = is_file($path);
        $webApp = (string) config('mobile_app.web_app');

        return view('public.download-app', PageSeo::for('download_app') + [
            'testflightUrl' => config('mobile_app.testflight_url'),
            'webAppUrl' => is_file(public_path($webApp.'/index.html')) ? url($webApp).'/' : null,
            'apkUrl' => $hasApk ? asset($apk).'?v='.filemtime($path) : null,
            'apkSize' => $hasApk ? round(filesize($path) / 1048576, 1) : null,
            'apkDate' => $hasApk ? date('Y-m-d', filemtime($path)) : null,
        ]);
    }

    public function connect(Request $request): View
    {
        $input = $request->validate(['challenge' => self::CHALLENGE_RULE]);

        return view('public.connect-app', PageSeo::for('connect_app') + ['challenge' => $input['challenge'], 'web' => $request->boolean('web')]);
    }

    /** Only this button press (with CSRF) hands out a code, so a link alone cannot take over an account. */
    public function approve(Request $request, MobileSignIn $signIn): RedirectResponse
    {
        $input = $request->validate(['challenge' => self::CHALLENGE_RULE]);
        $code = $signIn->issueCode($request->user(), $input['challenge']);

        // only these two fixed places can receive a code: the phone app, or the web app on this site
        $back = $request->boolean('web') ? url((string) config('mobile_app.web_app')).'/' : (string) config('mobile_app.callback');

        return redirect()->away($back.'?code='.$code);
    }
}
