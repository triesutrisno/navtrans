@extends('layouts.app')
@section('title')
    <a href="{{ url('/jnsorder') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Jenis Order
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data Jenis Order kedalam sistem')
@section('content')

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/jnsorder/update') }}/{{ $data->jns_order_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- KODE TYPE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Jenis Order *</label>
                <input type="text"
                       name="jns_order_kode"
                       value="{{ old('jns_order_kode', $data->jns_order_kode) }}"
                       maxlength="10"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_order_kode')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- NAMA TYPE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jenis order *</label>
                <input type="text"
                       name="jns_order_nama"
                       value="{{ old('jns_order_nama', $data->jns_order_nama) }}"
                       maxlength="100"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_order_nama')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- KETERANGAN TYPE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Jenis Order </label>
                <input type="text"
                       name="jns_order_keterangan"
                       value="{{ old('jns_order_keterangan', $data->jns_order_keterangan) }}"
                       maxlength="150"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_order_keterangan')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- PREFIX SO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Prefix SO *</label>
                <input type="text"
                       name="prefix_order"
                       value="{{ old('prefix_so', $data->prefix_order) }}"
                       maxlength="150"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('prefix_order')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- PREFIX SHIPMENT --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Prefix Shipment *</label>
                <input type="text"
                       name="prefix_shipment"
                       value="{{ old('prefix_shipment', $data->prefix_shipment) }}"
                       maxlength="150"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('prefix_shipment')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

             {{-- STATUS TYPE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                <select name="jns_order_status" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="1" {{ old('jns_order_status', $data->jns_order_status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="2" {{ old('jns_order_status', $data->jns_order_status) == '2' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                       
                @error('jns_order_status')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/jnsorder') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
