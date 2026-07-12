@extends('layouts.app')
@section('title')
    <a href="{{ url('/jenissim') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Master Jenis SIM
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data master jenis sim kedalam sistem')
@section('content')

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/jenissim/update') }}/{{ $data->jns_sim_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- NAMA JENIS SIM --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jenis SIM *</label>
                <input type="text"
                       name="jns_sim_nama"
                       value="{{ old('jns_sim_nama', $data->jns_sim_nama) }}"
                       maxlength="100"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('jns_sim_nama')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/jenissim') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
