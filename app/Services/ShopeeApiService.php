<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class ShopeeApiService
{
  /**
   * Ambil konfigurasi Shopee untuk user:
   * - Kalau user punya shopee_settings → pakai itu
   * - Kalau tidak → pakai default dari config('services.shopee')
   */
  public function resolveConfigForUser(User $user): array
  {
    $default = config('services.shopee');

    $setting = $user->shopeeSetting;

    return [
      'partner_id'   => $setting->partner_id   ?? ($default['partner_id'] ?? ''),
      'partner_key'  => $setting->partner_key  ?? ($default['partner_key'] ?? ''),
      'redirect_url' => $setting->redirect_url ?? ($default['redirect_url'] ?? url('/shopee/callback')),
      'base_url'     => $setting->base_url     ?? ($default['base_url'] ?? 'https://partner.shopeemobile.com'),
    ];
  }

  protected function resolveConfigForShop(Shop $shop): array
  {
    return $this->resolveConfigForUser($shop->user);
  }

  protected function generateSign(
    string $path,
    int $timestamp,
    string $partnerId,
    string $partnerKey,
    ?string $accessToken = null,
    ?int $shopId = null
  ): string {
    // Format ini contoh umum; sesuaikan dengan dokumen Shopee yang kamu pakai
    $baseString = $partnerId . $path . $timestamp;

    if ($accessToken) {
      $baseString .= $accessToken;
    }

    if ($shopId) {
      $baseString .= $shopId;
    }

    return hash_hmac('sha256', $baseString, $partnerKey);
  }

  public function getShopAuthUrlForUser(User $user): string
  {
    $cfg = $this->resolveConfigForUser($user);

    $path = '/api/v2/shop/auth_partner';
    $timestamp = time();
    $sign = $this->generateSign(
      $path,
      $timestamp,
      $cfg['partner_id'],
      $cfg['partner_key']
    );

    $query = http_build_query([
      'partner_id' => (int) $cfg['partner_id'],
      'timestamp'  => $timestamp,
      'sign'       => $sign,
      'redirect'   => $cfg['redirect_url'],
    ]);

    return rtrim($cfg['base_url'], '/') . $path . '?' . $query;
  }

  public function getAccessTokenForUser(User $user, string $code, int $shopId): array
  {
    $cfg = $this->resolveConfigForUser($user);

    $path = '/api/v2/auth/token/get';
    $timestamp = time();
    $sign = $this->generateSign(
      $path,
      $timestamp,
      $cfg['partner_id'],
      $cfg['partner_key']
    );

    $url = rtrim($cfg['base_url'], '/') . $path;

    $body = [
      'code'       => $code,
      'shop_id'    => $shopId,
      'partner_id' => (int) $cfg['partner_id'],
    ];

    $response = Http::post($url, array_merge($body, [
      'timestamp'  => $timestamp,
      'sign'       => $sign,
    ]));

    if (! $response->successful()) {
      throw new \RuntimeException('Shopee token error: ' . $response->body());
    }

    return $response->json();
  }

  public function refreshAccessToken(Shop $shop): array
  {
    $cfg = $this->resolveConfigForShop($shop);

    if (! $shop->refresh_token) {
      throw new \RuntimeException('Shop belum punya refresh_token');
    }

    $path = '/api/v2/auth/access_token/get';
    $timestamp = time();
    $sign = $this->generateSign(
      $path,
      $timestamp,
      $cfg['partner_id'],
      $cfg['partner_key']
    );

    $url = rtrim($cfg['base_url'], '/') . $path;

    $body = [
      'refresh_token' => $shop->refresh_token,
      'partner_id'    => (int) $cfg['partner_id'],
      'shop_id'       => (int) $shop->shop_id_external,
    ];

    $response = Http::post($url, array_merge($body, [
      'timestamp'  => $timestamp,
      'sign'       => $sign,
    ]));

    if (! $response->successful()) {
      throw new \RuntimeException('Shopee refresh token error: ' . $response->body());
    }

    $data = $response->json();

    $shop->update([
      'access_token'      => $data['access_token'] ?? $shop->access_token,
      'refresh_token'     => $data['refresh_token'] ?? $shop->refresh_token,
      'token_expires_at'  => now()->addSeconds($data['expire_in'] ?? 0),
    ]);

    return $data;
  }

  public function fetchProducts(Shop $shop, int $page = 1, int $pageSize = 50): array
  {
    $cfg = $this->resolveConfigForShop($shop);

    $path = '/api/v2/product/get_item_list';
    $timestamp = time();
    $sign = $this->generateSign(
      $path,
      $timestamp,
      $cfg['partner_id'],
      $cfg['partner_key'],
      $shop->access_token,
      (int) $shop->shop_id_external
    );

    $url = rtrim($cfg['base_url'], '/') . $path;

    $params = [
      'partner_id'   => (int) $cfg['partner_id'],
      'shop_id'      => (int) $shop->shop_id_external,
      'access_token' => $shop->access_token,
      'timestamp'    => $timestamp,
      'sign'         => $sign,
      'offset'       => ($page - 1) * $pageSize,
      'page_size'    => $pageSize,
    ];

    $response = Http::get($url, $params);

    if (! $response->successful()) {
      throw new \RuntimeException('Shopee fetch products error: ' . $response->body());
    }

    return $response->json();
  }
}
