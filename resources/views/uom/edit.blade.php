@extends('layouts.app')
@section('title')
    <a href="{{ url('/uom') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Master UoM
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data master UoM kedalam sistem')
@section('content')

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/uom/update') }}/{{ $data->uom_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- KODE UOM --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode UoM *</label>
                <input type="text"
                       name="uom_kode"
                       value="{{ old('uom_kode', $data->uom_kode) }}"
                       maxlength="10"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('uom_kode')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- NAMA UOM --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama UoM *</label>
                <input type="text"
                       name="uom_nama"
                       value="{{ old('uom_nama', $data->uom_nama) }}"
                       maxlength="100"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('uom_nama')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

             {{-- STATUS UOM --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                <select name="uom_status" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="1" {{ old('uom_status', $data->uom_status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="2" {{ old('uom_status', $data->uom_status) == '2' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                       
                @error('uom_status')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/uom') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
