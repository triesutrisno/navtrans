@extends('layouts.app')
@section('title')
    <a href="{{ url('/konversi') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Master Konversi UoM
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data master Konversi kedalam sistem')
@section('content')

<script>
document.addEventListener("DOMContentLoaded", function(){

    const oumId = new TomSelect("#uom_id",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const oumIdKonversi2 = new TomSelect("#uom_id_konversi",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

});
</script>

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/konversi/update') }}/{{ $data->konversi_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- KODE UOM --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode UoM *</label>
                <select name="uom_id" id="uom_id" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">-- Pilih UOM --</option>
                    @foreach($uom as $dtUom)
                        <option value="{{ $dtUom->uom_id }}" {{ old('uom_id', $data->uom_id) == $dtUom->uom_id ? 'selected' : '' }}>{{ $dtUom->uom_kode }}</option>
                    @endforeach
                </select>
                       
                @error('uom_id')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- KODE UOM KONVERSI --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode UoM Konversi *</label>
                <select name="uom_id_konversi" id="uom_id_konversi" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">-- Pilih UOM --</option>
                    @foreach($uom as $dtUom)
                        <option value="{{ $dtUom->uom_id }}" {{ old('uom_id_konversi', $data->uom_id_konversi) == $dtUom->uom_id ? 'selected' : '' }}>{{ $dtUom->uom_kode }}</option>
                    @endforeach
                </select>
                       
                @error('uom_id_konversi')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- UOM NILAI KONVERSI --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Konversi *</label>
                <input type="text"
                       name="uom_nilai_konversi"
                       value="{{ old('uom_nilai_konversi', $data->uom_nilai_konversi) }}"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('uom_nilai_konversi')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

             {{-- STATUS KONVERSI --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="konversi_status" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="1" {{ old('konversi_status', $data->konversi_status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="2" {{ old('konversi_status', $data->konversi_status) == '2' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                       
                @error('konversi_status')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/konversi') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
