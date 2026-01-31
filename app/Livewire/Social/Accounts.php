<?php

namespace App\Livewire\Social;

use App\Models\SocialAccount;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Accounts extends Component
{
    public $accounts = [];

    public $facebook_email;   // email yang akan diisi user

    public function mount()
    {
        $this->facebook_email = Auth::user()->facebook_email;
        $this->loadAccounts();
    }

    public function loadAccounts()
    {
        $this->accounts = SocialAccount::where('user_id', Auth::id())
            ->orderBy('platform')
            ->orderBy('account_name')
            ->get();
    }

    public function saveFacebookEmail()
    {
        $this->validate([
            'facebook_email' => 'nullable|email',
        ], [
            'facebook_email.email' => 'Format email Facebook tidak valid.',
        ]);

        $user = Auth::user();
        $user->facebook_email = $this->facebook_email ?: null;
        $user->save();

        session()->flash('status', 'Email akun Facebook berhasil disimpan.');
    }

    public function delete($id)
    {
        $acc = SocialAccount::where('user_id', Auth::id())->findOrFail($id);
        $acc->delete();

        $this->loadAccounts();

        session()->flash('status', 'Akun sosmed dihapus.');
    }

    public function render()
    {
        return view('livewire.social.accounts');
    }
}
