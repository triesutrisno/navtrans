@extends('layouts.app')
@section('title')
    <a href="{{ url('/nextnumber') }}"
       class="text-black-600 hover:text-blue-600 hover:none">
        Next Number
    </a>
    > Ubah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan ubah data Next Number kedalam sistem')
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

});
</script>

<div class="p-3 md:p-6">
    {{-- CARD --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ url('/nextnumber/update') }}/{{ $data->next_id }}"
              method="POST"
              class="space-y-5">
            @csrf
            
            {{-- JENIS ORDER --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode UoM *</label>
                <select name="jns_order_id" id="jns_order_id" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">-- Pilih Jenis Order --</option>
                    @foreach($jnsorder as $dtJnsorder)
                        <option value="{{ $dtJnsorder->jns_order_id }}" {{ old('jns_order_id', $data->jns_order_id) == $dtJnsorder->jns_order_id ? 'selected' : '' }}>{{ $dtJnsorder->jns_order_kode }}</option>
                    @endforeach
                </select>
                       
                @error('jns_order_id')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- TAHUN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun *</label>
                <select name="tahun" id="tahun" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="">-- Pilih Tahun --</option>
                    @php
                        $thn = "2026";
                        $thna = date("Y")+1;
                    @endphp
                    @for($i=$thn;$i<=$thna;$i++)
                        <option value="{{ $i }}" {{ old('tahun', $data->tahun) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                       
                @error('tahun')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- LAST NUMBER SO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Konversi *</label>
                <input type="text"
                       name="last_number_so"
                       value="{{ old('last_number_so', $data->last_number_so) }}"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('last_number_so')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

            {{-- LAST NUMBER SHIPMENT --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nilai Konversi *</label>
                <input type="text"
                       name="last_number_shipment"
                       value="{{ old('last_number_shipment', $data->last_number_shipment) }}"
                       class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                       
                @error('last_number_shipment')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>

             {{-- STATUS --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="1" {{ old('status', $data->status) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="2" {{ old('status', $data->status) == '2' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                       
                @error('status')
                    <div class="text-red-500 text-sm mt-1"> {{ $message }}</div>
                @enderror
            </div>
            
            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ url('/nextnumber') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection
