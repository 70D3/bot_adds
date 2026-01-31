<?php

namespace App\Livewire\Shopee;

use App\Models\ShopeeSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Settings extends Component
{
    public $partner_id;
    public $partner_key;
    public $redirect_url;
    public $base_url;

    public function mount()
    {
        $user = Auth::user();

        $setting = $user->shopeeSetting;

        // Ambil default dari config services kalau setting user belum ada
        $default = config('services.shopee');

        $this->partner_id   = $setting->partner_id   ?? ($default['partner_id'] ?? '');
        $this->partner_key  = $setting->partner_key  ?? ($default['partner_key'] ?? '');
        $this->redirect_url = $setting->redirect_url ?? ($default['redirect_url'] ?? url('/shopee/callback'));
        $this->base_url     = $setting->base_url     ?? ($default['base_url'] ?? 'https://partner.shopeemobile.com');
    }

    public function save()
    {
        $data = $this->validate([
            'partner_id'   => 'required|string',
            'partner_key'  => 'required|string',
            'redirect_url' => 'required|url',
            'base_url'     => 'required|url',
        ]);

        ShopeeSetting::updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        session()->flash('status', 'Konfigurasi Shopee berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.shopee.settings');
    }
}
