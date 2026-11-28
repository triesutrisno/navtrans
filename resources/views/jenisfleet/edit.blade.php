@extends('layouts.app')
@section('title')
    <a href="{{ url('/jenisfleet') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Master Jenis Fleet
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data master jenis fleet kedalam sistem')
@section('content')

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/jenisfleet/update') }}/{{ $data->jns_fleet_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- KODE JENIS FLEET --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Jenis Fleet *</label>
                <input type="text"
                       name="jns_fleet_kode"
                       value="{{ old('jns_fleet_kode', $data->jns_fleet_kode) }}"
                       maxlength="10"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_fleet_kode')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- NAMA JENIS FLEET --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jenis Fleet *</label>
                <input type="text"
                       name="jns_fleet_nama"
                       value="{{ old('jns_fleet_nama', $data->jns_fleet_nama) }}"
                       maxlength="100"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_fleet_nama')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

             {{-- TONASE JENIS FLEET --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tonase Jenis Fleet *</label>
                <input type="text"
                       name="jns_fleet_tonase"
                       value="{{ old('jns_fleet_tonase', $data->jns_fleet_tonase) }}"
                       maxlength="100"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_fleet_tonase')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/jenisfleet') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
