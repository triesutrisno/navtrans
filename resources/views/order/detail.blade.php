@extends('layouts.app')
@section('title')
    <a href="{{ url('/order') }}"
       class="text-black-600 hover:text-blue-800 hover:none">
        Sales Order
    </a>
    > Detail Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melihat detail data sales order kedalam sistem')
@section('content')


{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div class="flex items-center gap-2">
        <a href="{{ url('/order') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-lg transition"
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
                {{ $data->order_number }}
            </h1>

            <div class="mt-2 text-gray-500">
                 {{ \Carbon\Carbon::parse($data->order_date)->format('d-m-Y') }}
                |
                {{ $data->rjnsorder?->jns_order_nama }}
                |
                {{ $data->rjnsfleet?->jns_fleet_nama }}
            </div>
        </div>
        <div>
            @if($data->order_status=='1')
                <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full font-semibold">
                    NEW
                </span>
            @else
                <span class="bg-red-100 text-red-700 px-5 py-2 rounded-full font-semibold">
                    EXPIRED
                </span>
            @endif
        </div>
    </div>
</div>
<br />

<!-- SUMMARY -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">    
    <div class="bg-white rounded-md shadow p-5">
        <div class="text-gray-400 text-sm">
            Customer
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->rcustomer?->customer_nama }}
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            Lokasi Muat
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->rplant?->lokasi_nama }}
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            Lokasi Bongkar
        </div>
        <div class="mt-2 text-md font-bold">
            {{ $data->rshipto?->lokasi_nama }}
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <div class="text-gray-400 text-sm">
            Tgl Rencana Kirim
        </div>
        <div class="mt-2 text-md font-bold">
           {{ \Carbon\Carbon::parse($data->tgl_kirim)->format('d-m-Y') }}
        </div>
    </div>
</div>
<br />

 <!-- DETAIL -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Driver -->
    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                👨 Informasi Order
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Nomer Order</td>
                    <td class="font-semibold">{{ $data->order_number }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Customer</td>
                    <td>{{ $data->rcustomer?->customer_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Lokas Muat</td>
                    <td>{{ $data->rplant?->lokasi_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Lokasi Bongkar</td>
                    <td>{{ $data->rshipto?->lokasi_nama }}</td>
                </tr>                
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Jenis Order</td>
                    <td>{{ $data->rjnsorder?->jns_order_nama }}</td>
                </tr>                
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Jenis Armada</td>
                    <td>{{ $data->rjnsfleet?->jns_fleet_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Tgl Order</td>
                    <td>{{ \Carbon\Carbon::parse($data->order_date)->format('d-m-Y') }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Tgl Kirim</td>
                    <td>{{ \Carbon\Carbon::parse($data->tgl_kirim)->format('d-m-Y') }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Tgl Expired</td>
                    <td>
                        {{ \Carbon\Carbon::parse($data->tgl_expired)->format('d-m-Y') }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <!-- Material -->
    <div class="bg-white rounded-2xl shadow">
        <div class="border-b px-6 py-4">
            <h2 class="font-bold text-red-600">
                🚚 Informasi Material
            </h2>
        </div>
        <div class="p-6">
            <table class="w-full">
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Kode Material</td>
                    <td>{{ $data->rmaterial?->material_kode }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Nama Material</td>
                    <td>{{ $data->rmaterial?->material_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">UoM</td>
                    <td>{{ $data->ruom?->uom_nama }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Total Qty</td>
                    <td>{{ $data->qty }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Total Qty (Ton)</td>
                    <td>{{ $data->ton_qty }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Qty Rilis</td>
                    <td>{{ $data->qty_rilis }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Qty Rilis (Ton)</td>
                    <td>{{ $data->ton_qty_rilis }}</td>
                </tr>
                
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Qty Sisa</td>
                    <td>{{ $data->qty_sisa }}</td>
                </tr>
                <tr class="border-b">
                    <td class="py-3 text-gray-500">Qty Sisa (Ton)</td>
                    <td>{{ $data->ton_qty_sisa }}</td>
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
