@extends('layouts.app')
@section('title')
    <a href="{{ url('/lokasi') }}"
       class="text-black-600 hover:text-blue-800 hover:none">
        Master Lokasi
    </a>
    > Detail Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melihat detail data master lokasi kedalam sistem')
@section('content')

<div class="p-3 md:p-6">
    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div class="flex items-center gap-2">
            @if(hasMenuAccess(11, 'mrr'))
            <a href="{{ url('/lokasi') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition"
                title="Kembali">

                    <svg fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="w-5 h-5">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
            </a>            
            @endif
        </div>
    </div>
    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Header --}}
        <div class="w-full overflow-x-auto">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 uppercase text-xs">Data Lokasi Detail</th>
                    </tr>
                    <tr>
                        <td>
                            <div class="space-y-6">

                            <!-- CARD INFORMASI -->
                            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                                <div class="px-6 py-4 border-b bg-gray-50 rounded-t-xl">
                                    <h2 class="uppercase text-xs text-xs font-semibold text-gray-700">
                                        📍 Informasi Lokasi
                                    </h2>
                                </div>
                                <div class="p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="text-gray-500 text-sm">Kode Lokasi</label>
                                            <div class="font-semibold">
                                                {{ $data->lokasi_kode }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Nama Lokasi</label>
                                            <div class="font-semibold">
                                                {{ $data->lokasi_nama }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Plant</label>
                                            <div class="font-semibold">
                                                {{ $data->is_plant == '1' ? 'Ya' : 'Tidak' }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Ship To</label>
                                            <div class="font-semibold">
                                                {{ $data->is_shipto == '1' ? 'Ya' : 'Tidak' }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">PIC</label>
                                            <div class="font-semibold">
                                                {{ $data->lokasi_pic }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Status</label>

                                            <span class="px-3 py-1 rounded-full text-sm
                                                bg-green-100 text-green-700">
                                                {{ $data->lokasi_status == '1' ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CARD Wilayah -->
                            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                                <div class="px-6 py-4 border-b bg-gray-50 rounded-t-xl">
                                    <h2 class="uppercase text-xs font-semibold text-gray-700">
                                        🌍 Wilayah
                                    </h2>
                                </div>
                                <div class="p-6">
                                    <div class="grid md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="text-gray-500 text-sm">Provinsi</label>
                                            <div class="font-semibold">
                                                {{ $data->kecamatan?->kota?->propinsi?->propinsi_nama }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Kota</label>
                                            <div class="font-semibold">
                                                {{ $data->kecamatan?->kota?->kota_nama }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Kecamatan</label>
                                            <div class="font-semibold">
                                                {{ $data->kecamatan?->kecamatan_nama }}
                                            </div>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="text-gray-500 text-sm">Alamat</label>
                                            <div class="font-semibold">
                                                {{ $data->lokasi_alamat }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CARD KOORDINAT -->
                             <div class="bg-white rounded-xl shadow-md border border-gray-200">
                                <div class="px-6 py-4 border-b bg-gray-50 rounded-t-xl">
                                    <h2 class="uppercase text-xs font-semibold text-gray-700">
                                        📌 Koordinat
                                    </h2>
                                </div>
                                <div class="p-6">
                                    <div class="grid md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="text-gray-500 text-sm">Latitude</label>
                                            <div class="font-semibold">
                                                {{ $data->latitude1 }}
                                            </div>
                                        </div>
                                        <div>
                                            <label class="text-gray-500 text-sm">Longitude</label>
                                            <div class="font-semibold">
                                                {{ $data->longitude1 }}
                                            </div>
                                        </div>
                                        <br />
                                        <div class="md:col-span-2">
                                            <a href="https://www.google.com/maps?q={{ $data->latitude1 }},{{ $data->longitude1 }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-2
                                                    bg-blue-600 hover:bg-blue-700
                                                    text-white px-2 py-2 rounded-lg">
                                                📍 Lihat di Google Maps
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
        </div>
        {{-- Footer --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 px-4 md:px-6 py-4 border-t bg-gray-50">
        
        </div>
    </div>
</div>

@endsection
