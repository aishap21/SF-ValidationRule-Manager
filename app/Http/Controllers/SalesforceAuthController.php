<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

class SalesforceAuthController extends Controller
{
    public function redirectToSalesforce()
    {
        $codeVerifier = bin2hex(random_bytes(64));
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');
        $state = bin2hex(random_bytes(16));

        
        Cache::put('pkce_verifier_' . $state, $codeVerifier, now()->addMinutes(10));

        $params = http_build_query([
            'response_type' => 'code',
            'client_id' => config('services.salesforce.client_id'),
            'redirect_uri' => config('services.salesforce.redirect_uri'),
            'scope' => 'api refresh_token',
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'state' => $state,
        ]);

        return redirect(config('services.salesforce.login_url') . '/services/oauth2/authorize?' . $params);
    }

    public function handleCallback(Request $request)
    {
        $state = $request->get('state');
        $codeVerifier = Cache::get('pkce_verifier_' . $state);

        if (!$codeVerifier) {
            dd('No verifier found — state missing or expired: ' . $state);
        }

        $response = Http::asForm()->post(config('services.salesforce.login_url') . '/services/oauth2/token', [
            'grant_type' => 'authorization_code',
            'code' => $request->get('code'),
            'client_id' => config('services.salesforce.client_id'),
            'client_secret' => config('services.salesforce.client_secret'),
            'redirect_uri' => config('services.salesforce.redirect_uri'),
            'code_verifier' => $codeVerifier,
        ]);

        $data = $response->json();

        if ($response->failed()) {
            dd($data);
        }

        Cache::forget('pkce_verifier_' . $state);

        Session::put('sf_access_token', $data['access_token']);
        Session::put('sf_instance_url', $data['instance_url']);

        return redirect('/validation-rules');
    }
}