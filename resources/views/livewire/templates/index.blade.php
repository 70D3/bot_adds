<div class="max-w-5xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Template Caption</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded px-4 py-2">
            {{ session('status') }}
        </div>
    @endif

    {{-- Form Create / Edit --}}
    <div class="bg-white shadow rounded-md p-4 mb-8">
        <h2 class="text-lg font-semibold mb-4">
            @if ($editingId)
                Edit Template
            @else
                Tambah Template Baru
            @endif
        </h2>

        <form wire:submit.prevent="save" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Template</label>
                <input type="text" wire:model="name"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Platform (opsional, contoh: instagram, facebook)
                </label>
                <input type="text" wire:model="platform"
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('platform') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Isi Template
                    <span class="text-xs text-gray-500">
                        (Gunakan variabel: {{ '{' }}{nama_produk}}, {{ '{' }}{harga}}, {{ '{' }}{link_shopee}}, dll)
                    </span>
                </label>
                <textarea rows="4" wire:model="template_text"
                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                @error('template_text') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md
                               font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500
                               active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    @if ($editingId)
                        Update
                    @else
                        Simpan
                    @endif
                </button>

                @if ($editingId)
                    <button type="button" wire:click="resetForm"
                            class="text-sm text-gray-600 hover:underline">
                        Batal edit
                    </button>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Template --}}
    <div class="bg-white shadow rounded-md p-4">
        <h2 class="text-lg font-semibold mb-4">Daftar Template</h2>

        @if (count($templates) === 0)
            <p class="text-sm text-gray-500">Belum ada template. Tambah template di form di atas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Nama</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Platform</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Template</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($templates as $template)
                            <tr class="border-b last:border-0">
                                <td class="px-3 py-2 align-top">
                                    {{ $template->name }}
                                </td>
                                <td class="px-3 py-2 align-top">
                                    {{ $template->platform ?? '-' }}
                                </td>
                                <td class="px-3 py-2 align-top text-gray-700">
                                    <pre class="whitespace-pre-wrap text-xs">{{ $template->template_text }}</pre>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <button wire:click="edit({{ $template->id }})"
                                            class="text-indigo-600 hover:underline text-xs mr-2">
                                        Edit
                                    </button>
                                    <button wire:click="delete({{ $template->id }})"
                                            onclick="if(!confirm('Yakin hapus template ini?')) { event.stopImmediatePropagation(); }"
                                            class="text-red-600 hover:underline text-xs">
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