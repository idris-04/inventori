<x-filament::page>
    <x-filament::section>
        <x-slot name="heading">
            Detail Kategori: {{ $this->getRecord()?->nama_kategori ?? '-' }}
        </x-slot>
        {{ $this->table }}
    </x-filament::section>
</x-filament::page>
