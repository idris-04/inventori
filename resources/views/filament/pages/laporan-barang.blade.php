<x-filament::page>
    <h1 class="text-xl font-bold mb-4">Laporan Data Barang</h1>

    <form method="GET" class="flex flex-wrap items-end gap-4 mb-6">
        <div>
            <label for="tahun_perolehan" class="block text-sm font-medium text-gray-700 mb-1">
                Filter Tahun
            </label>
            <select
                name="tahun_perolehan"
                id="tahun_perolehan"
                class="w-48 border-gray-300 rounded-lg shadow-sm focus:ring-primary-500 focus:border-primary-500
                    text-black dark:text-white bg-white dark:bg-gray-800 border dark:border-gray-600">
                <option value="">-- Semua Tahun --</option>
                @foreach (\App\Models\Barang::select('tahun_perolehan')->distinct()->orderByDesc('tahun_perolehan')->pluck('tahun_perolehan') as $tahun)
                    <option value="{{ $tahun }}" {{ request('tahun_perolehan') == $tahun ? 'selected' : '' }}>
                        {{ $tahun }}
                    </option>
                @endforeach
            </select>
        </div>
            <x-filament::button type="submit" color="info">
                Terapkan
            </x-filament::button>
    <div class="flex gap-2 ml-auto">
            <x-filament::button
                tag="a"
                href="{{ route('barangs.export', ['tahun_perolehan' => request('tahun_perolehan')]) }}"
                color="danger"
                icon="heroicon-o-arrow-down-tray"
                target="_blank">
                Export PDF
            </x-filament::button>
            <x-filament::button
                tag="a"
                href="{{ route('barangs.excel', ['tahun_perolehan' => request('tahun_perolehan')]) }}"
                color="success"
                icon="heroicon-o-arrow-down-tray"
                target="_blank">
                Export Excel
            </x-filament::button>
        </div>
    </form>
    {{ $this->table }}
</x-filament::page>
