<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Services\ShopeeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopeeController extends Controller
{
    protected ShopeeApiService $shopee;

    public function __construct(ShopeeApiService $shopee)
    {
        $this->middleware('auth');
        $this->shopee = $shopee;
    }

    public function connect()
    {
        $user = Auth::user();

        $url = $this->shopee->getShopAuthUrlForUser($user);

        return redirect()->away($url);
    }

    public function callback(Request $request)
    {
        $code    = $request->query('code');
        $shopId  = (int) $request->query('shop_id');
        $partner = $request->query('partner_id');

        if (! $code || ! $shopId) {
            return redirect()->route('dashboard')->with('error', 'Otorisasi Shopee gagal: parameter tidak lengkap.');
        }

        $user = Auth::user();
        $cfg  = app(ShopeeApiService::class)->resolveConfigForUser($user); // kalau method protected, buat public kecil khusus untuk partner_id, atau cukup bandingkan langsung ke input user.

        if ($partner != $cfg['partner_id']) {
            return redirect()->route('dashboard')->with('error', 'Otorisasi Shopee gagal: partner_id tidak cocok.');
        }

        try {
            $tokenData = $this->shopee->getAccessTokenForUser($user, $code, $shopId);
        } catch (\Throwable $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal ambil token Shopee: ' . $e->getMessage());
        }

        $accessToken  = $tokenData['access_token']  ?? null;
        $refreshToken = $tokenData['refresh_token'] ?? null;
        $expireIn     = $tokenData['expire_in']     ?? null;

        $shop = Shop::updateOrCreate(
            [
                'user_id'          => $user->id,
                'platform'         => 'shopee',
                'shop_id_external' => (string) $shopId,
            ],
            [
                'name'             => $tokenData['shop_name'] ?? null,
                'access_token'     => $accessToken,
                'refresh_token'    => $refreshToken,
                'token_expires_at' => $expireIn ? now()->addSeconds($expireIn) : null,
            ]
        );

        return redirect()
            ->route('dashboard')
            ->with('status', 'Toko Shopee terhubung: ' . ($shop->name ?? $shop->shop_id_external));
    }
}
