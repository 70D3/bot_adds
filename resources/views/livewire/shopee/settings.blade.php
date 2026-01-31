<div class="max-w-3xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Pengaturan Integrasi Shopee</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded px-4 py-2">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="bg-white shadow rounded-md p-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">
                Partner ID
            </label>
            <input type="text" wire:model="partner_id"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            @error('partner_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Partner Key
            </label>
            <input type="text" wire:model="partner_key"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            @error('partner_key') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Redirect URL
            </label>
            <input type="text" wire:model="redirect_url"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            <p class="text-xs text-gray-500 mt-1">
                Harus sama dengan Redirect URL yang didaftarkan di Shopee Open Platform.
            </p>
            @error('redirect_url') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Base URL API Shopee
            </label>
            <input type="text" wire:model="base_url"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
            <p class="text-xs text-gray-500 mt-1">
                Default: https://partner.shopeemobile.com (bisa berbeda per region, cek dokumentasi Shopee).
            </p>
            @error('base_url') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md
                           font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500
                           active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:ring-offset-2">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>