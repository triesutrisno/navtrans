@extends('layouts.app')
@section('title')
    <a href="{{ url('/lokasi') }}"
       class="text-black-600 hover:text-blue-800 hover:none">
        Master Armada
    </a>
    > Detail Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melihat detail data master armada kedalam sistem')
@section('content')


{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div class="flex items-center gap-2">
        <a href="{{ url('/armada') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition"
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


 <!-- CARD -->
<div class="bg-white rounded-2xl shadow">
    <div class="flex justify-between items-center p-6">
        <div>
            <h1 class="text-sm font-bold text-gray-800">
                {{ $data->fleet_nopol }}
            </h1>

            <div class="mt-2 text-gray-500">
                {{ $data->jenisFleet?->jns_fleet_nama }}
                |
                {{ $data->transporter?->transporter_nama }}
                |
                {{ $data->supir?->driver_nama }}
            </div>
        </div>
        <div>
            @if($data->fleet_status=='1')
                <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">
                    Aktif
                </span>
            @else
                <span class="bg-red-100 text-red-700 px-5 py-2 rounded-full font-semibold">
                    Non Aktif
                </span>
            @endif
        </div>
    </div>
</div>
<br />

<!-- SUMMARY -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            Transporter
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->transporter?->transporter_nama }}
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            Driver
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->supir?->driver_nama }}
        </div>
    </div>
    <div class="bg-white rounded-md shadow p-5">
        <div class="text-gray-400 text-sm">
            Tonase
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->jenisFleet?->jns_fleet_tonase }} Ton
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            GPS
        </div>
        <div class="mt-2 text-md">
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                Online
            </span>
        </div>
    </div>
</div>
<br />

 <!-- DETAIL -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Armada -->
    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                🚚 Informasi Armada
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3 text-gray-500 w-1/3">Nomor Polisi</td>
                    <td class="font-semibold">{{ $data->fleet_nopol }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Nomor Pintu</td>
                    <td>{{ $data->fleet_nopin }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Transporter</td>
                    <td>{{ $data->transporter?->transporter_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Jenis Armada</td>
                    <td>{{ $data->jenisFleet?->jns_fleet_nama }}</td>
                </tr>
                <tr>
                    <td class="py-3 text-gray-500">Tonase</td>
                    <td>{{ $data->jenisFleet?->jns_fleet_tonase }} Ton</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Expired STNK</td>
                    <td>{{ \Carbon\Carbon::parse($data->tgl_expired_stnk)->format('d-m-Y') }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Expired KIR</td>
                    <td>{{ \Carbon\Carbon::parse($data->tgl_expired_kir)->format('d-m-Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Driver -->
    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                👨 Informasi Driver
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3 text-gray-500 w-1/3">Nama Driver</td>
                    <td>{{ $data->supir?->driver_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">No KTP</td>
                    <td>{{ $data->supir?->driver_ktp }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">No BPJS</td>
                    <td>{{ $data->supir?->driver_no_bpjs }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">SIM</td>
                    <td>{{ $data->supir?->driver_no_sim }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Jenis SIM</td>
                    <td>{{ $data->supir?->jenisSim?->jns_sim_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Expired SIM</td>
                    <td>
                        {{ \Carbon\Carbon::parse($data->supir?->tgl_expired_sim)->format('d-m-Y') }}
                    </td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">HP</td>
                    <td>{{ $data->supir?->driver_hp }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
<br />

<!-- Bottom -->
<!--
<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                📄 Dokumen
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3">STNK</td>
                    <td>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                            Berlaku
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="py-3">KIR</td>
                    <td>
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                            10 Hari Lagi
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                📡 GPS
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3">Status GPS</td>
                    <td>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                            Online
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="py-3">Lokasi Terakhir</td>
                    <td>Plant Tuban</td>
                </tr>
            </table>
        </div>
    </div>
</div>
-->
@endsection
