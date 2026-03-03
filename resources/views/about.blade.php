<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Biodata Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Informasi Mahasiswa</h3>
                <ul>
                    <li><strong>Nama:</strong> Tegar Haikal Ramadhan</li>
                    <li><strong>NIM:</strong> 20230140201</li>
                    <li><strong>Program Studi:</strong> Teknologi Informasi</li>
                    <li><strong>Hobi:</strong> Coding & Web Dev</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>