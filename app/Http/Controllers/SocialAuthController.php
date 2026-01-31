<?php

namespace App\Http\Controllers;

use App\Models\SocialAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SocialAuthController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    protected function facebookConfig(): array
    {
        $cfg = config('services.facebook');

        if (! $cfg['client_id'] || ! $cfg['client_secret'] || ! $cfg['redirect']) {
            throw new \RuntimeException('Konfigurasi Facebook belum lengkap di .env / config.services');
        }

        return $cfg;
    }

    /**
     * Redirect ke halaman login/izin Facebook.
     */
    public function redirectFacebook()
    {
        $cfg = $this->facebookConfig();

        $baseAuthUrl = 'https://www.facebook.com/' . $cfg['graph_version'] . '/dialog/oauth';

        $scopes = [
            'public_profile',
            'email',
            'pages_show_list',
            'pages_read_engagement',
            'pages_manage_posts',
            'pages_manage_engagement',
        ];

        $params = [
            'client_id'     => $cfg['client_id'],
            'redirect_uri'  => $cfg['redirect'],
            'scope'         => implode(',', $scopes),
            'response_type' => 'code',
            // Bisa tambahkan 'state' untuk keamanan tambahan
        ];

        $url = $baseAuthUrl . '?' . http_build_query($params);

        return redirect()->away($url);
    }

    /**
     * Callback setelah user login dan memberi izin.
     * Di sini kita:
     *  - Tukar ?code jadi access_token
     *  - Ambil long-lived token
     *  - Ambil daftar Pages dan simpan ke social_accounts
     */
    public function callbackFacebook(Request $request)
    {
        $cfg = $this->facebookConfig();

        $code = $request->query('code');

        if (! $code) {
            return redirect()
                ->route('social.accounts')
                ->with('error', 'Facebook: kode otorisasi tidak ditemukan.');
        }

        // 1. Tukar code menjadi short-lived user access token
        $tokenUrl = $cfg['graph_url'] . '/' . $cfg['graph_version'] . '/oauth/access_token';

        $tokenResponse = Http::asForm()->post($tokenUrl, [
            'client_id'     => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri'  => $cfg['redirect'],
            'code'          => $code,
        ]);

        if (! $tokenResponse->successful()) {
            return redirect()
                ->route('social.accounts')
                ->with('error', 'Gagal ambil access token Facebook: ' . $tokenResponse->body());
        }

        $tokenData     = $tokenResponse->json();
        $userToken     = $tokenData['access_token'] ?? null;

        if (! $userToken) {
            return redirect()
                ->route('social.accounts')
                ->with('error', 'Access token Facebook kosong.');
        }

        // 2. Tukar ke long-lived user token (lebih panjang masa aktif)
        $longTokenUrl = $cfg['graph_url'] . '/oauth/access_token';

        $longTokenResponse = Http::asForm()->get($longTokenUrl, [
            'grant_type'        => 'fb_exchange_token',
            'client_id'         => $cfg['client_id'],
            'client_secret'     => $cfg['client_secret'],
            'fb_exchange_token' => $userToken,
        ]);

        $longTokenData = $longTokenResponse->json();
        $longUserToken = $longTokenData['access_token'] ?? $userToken;

        // 3. Ambil daftar Pages yang dikelola user
        $pagesUrl = $cfg['graph_url'] . '/' . $cfg['graph_version'] . '/me/accounts';

        $pagesResponse = Http::get($pagesUrl, [
            'access_token' => $longUserToken,
            'fields'       => 'id,name,access_token,category,perms',
        ]);

        if (! $pagesResponse->successful()) {
            return redirect()
                ->route('social.accounts')
                ->with('error', 'Gagal ambil daftar Pages: ' . $pagesResponse->body());
        }

        $pagesData = $pagesResponse->json();
        $pages     = $pagesData['data'] ?? [];

        if (empty($pages)) {
            return redirect()
                ->route('social.accounts')
                ->with('error', 'Tidak ada Facebook Page yang bisa diakses akun ini.');
        }

        $user = Auth::user();
        $count = 0;

        foreach ($pages as $page) {
            if (! isset($page['id'], $page['name'], $page['access_token'])) {
                continue;
            }

            SocialAccount::updateOrCreate(
                [
                    'user_id'            => $user->id,
                    'platform'           => 'facebook',
                    'account_id_external' => $page['id'],
                ],
                [
                    'account_name'       => $page['name'],
                    'access_token'       => $page['access_token'], // page access token
                    'meta'               => [
                        'category' => $page['category'] ?? null,
                        'perms'    => $page['perms'] ?? [],
                        'user_token' => $longUserToken,
                    ],
                    'token_expires_at'   => null, // Graph biasanya tidak kirim expired untuk page token
                ]
            );

            $count++;
        }

        return redirect()
            ->route('social.accounts')
            ->with('status', "Berhasil menghubungkan {$count} Facebook Page.");
    }
}
