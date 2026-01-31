<div class="max-w-5xl mx-auto py-8 space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Akun Sosial Media</h1>

        <div>
            <a href="{{ route('social.facebook.connect') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md
                      font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                CONNECT FACEBOOK PAGE
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="text-sm text-green-700 bg-green-100 border border-green-200 rounded px-4 py-2">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="text-sm text-red-700 bg-red-100 border border-red-200 rounded px-4 py-2">
            {{ session('error') }}
        </div>
    @endif

    {{-- FORM EMAIL AKUN FACEBOOK --}}
    <div class="bg-white shadow rounded-md p-6">
        <h2 class="text-lg font-semibold mb-2">Email Akun Facebook</h2>
        <p class="text-sm text-gray-600 mb-4">
            Isi email akun Facebook yang digunakan untuk mengelola Page.
            Email ini hanya untuk catatan internal aplikasi saat proses posting.
        </p>

        <form wire:submit.prevent="saveFacebookEmail" class="flex items-center space-x-3">
            <div class="flex-1">
                <input type="email"
                       wire:model.defer="facebook_email"
                       placeholder="email-facebook@domain.com"
                       class="block w-full border-gray-300 rounded-md shadow-sm
                              focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                @error('facebook_email')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md
                               font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    {{-- CARD AKUN TERHUBUNG --}}
    <div class="bg-white shadow rounded-md p-6">
        <h2 class="text-lg font-semibold mb-2">Akun Terhubung</h2>

        @if (count($accounts) === 0)
            <p class="text-sm text-gray-500">
                Belum ada akun sosial media yang terhubung.
                Klik tombol <strong>CONNECT FACEBOOK PAGE</strong> di atas.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Platform</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Nama Akun</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">ID Eksternal</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $acc)
                            <tr class="border-t">
                                <td class="px-3 py-2 capitalize">
                                    {{ $acc->platform }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $acc->account_name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-xs text-gray-600">
                                    {{ $acc->account_id_external }}
                                </td>
                                <td class="px-3 py-2">
                                    <button wire:click="delete({{ $acc->id }})"
                                            onclick="if(!confirm('Yakin hapus akun ini?')) { event.stopImmediatePropagation(); }"
                                            class="text-xs text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>