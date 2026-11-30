@extends('layouts.app')
@section('title')
    <a href="{{ url('/order') }}"
       class="text-black-600 hover:text-blue-800 hover:none">
        Sales Order
    </a>
    > Tambah Data
@endsection
@section('subtitle', 'Halaman ini digunakan untuk melakukan tambah data sales order kedalam sistem')
@section('content')

<script>
document.addEventListener("DOMContentLoaded", function(){

    const custId = new TomSelect("#customer_id",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const plantId = new TomSelect("#plant",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const shiptoId = new TomSelect("#shipto",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const materialId = new TomSelect("#material_id",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const oumId = new TomSelect("#uom_id",{
        create:false,
        sortField:{
            field:"text",
            direction:"asc"
        }
    });

    const jnsOrder = new TomSelect("#jns_order_id",{
            create:false,
            sortField:{
                field:"text",
                direction:"asc"
            }
    });

    const jnsFleet = new TomSelect("#jns_fleet_id",{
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

        <form action="{{ url('/order/store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- GRID 2 KOLOM --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- KOLOM KIRI --}}
                <div class="space-y-5">

                    {{-- TANGGAL ORDER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tgl Order  : {{ date('d-m-Y') }}
                        </label>
                        <!--
                        <input type="date"
                            name="order_date"
                            value="{{ date('Y-m-d') }}"
                            disabled = true
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">

                        @error('order_date')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                        -->
                    </div>

                    <br />

                    {{-- CUSTOMER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Customer *
                        </label>
                        <select name="customer_id" id="customer_id"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Customer --</option>
                            @foreach($dtCust as $dteCust)
                                <option value="{{ $dteCust->id }}"
                                    {{ old('customer_id') == $dteCust->id ? 'selected' : '' }}>
                                    {{ $dteCust->customer_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('customer_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PLANT --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Muat *
                        </label>
                        <select name="plant" id="plant"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Lokasi Muat --</option>
                            @foreach($dtLok as $dteLok)
                                <option value="{{ $dteLok->id }}"
                                    {{ old('plant') == $dteLok->id ? 'selected' : '' }}>
                                    {{ $dteLok->lokasi_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('plant')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- JENIS ARMADA --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Armada *
                        </label>
                        <select name="jns_fleet_id" id="jns_fleet_id"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Jenis Fleet --</option>
                            @foreach($dtjnsfleet as $dtejnsfleet)
                                <option value="{{ $dtejnsfleet->jns_fleet_id }}"
                                    {{ old('jns_fleet_id') == $dtejnsfleet->jns_fleet_id ? 'selected' : '' }}>
                                    {{ $dtejnsfleet->jns_fleet_kode }} | {{ $dtejnsfleet->jns_fleet_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('jns_fleet_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NAMA MATERIAL --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Material *
                        </label>
                        <select name="material_id" id="material_id"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Material --</option>
                            @foreach($dtMat as $dteMat)
                                <option value="{{ $dteMat->material_id }}"
                                    {{ old('plant') == $dteMat->material_id ? 'selected' : '' }}>
                                    {{ $dteMat->material_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('material_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Qty --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Qty Order *
                        </label>
                        <input type="text"
                            name="qty"
                            value="{{ old('qty') }}"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">

                        @error('qty')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TANGGAL RENCANA KIRIM --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tgl Rencana Kirim *
                        </label>
                        <input type="date"
                            name="tgl_kirim"
                            value="{{ old('tgl_kirim') }}"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">

                        @error('tgl_kirim')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>                                     

                </div>

                {{-- KOLOM KANAN --}}
                <div class="space-y-5">

                    {{-- ORDER NUMBER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            No Order : <span class="text-red-500 text-sm mt-1">{{ $soNumber }}</span>
                        </label>
                        <input type="hidden" name="order_number" value="{{ $soNumber }}" readonly = true
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                        <!--
                        @error('order_number')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                        -->
                    </div> 

                    <br />

                    {{-- JENIS ORDER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Order *
                        </label>
                        <select name="jns_order_id" id="jns_order_id"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Jenis Order --</option>
                            @foreach($dtjns as $dteJns)
                                <option value="{{ $dteJns->jns_order_id }}"
                                    {{ old('jns_order_id') == $dteJns->jns_order_id ? 'selected' : '' }}>
                                    {{ $dteJns->jns_order_kode }} | {{ $dteJns->jns_order_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('jns_order_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SHIPTO --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Bongkar *
                        </label>
                        <select name="shipto" id="shipto"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Lokasi Bongkar --</option>
                            @foreach($dtLok as $dteLok)
                                <option value="{{ $dteLok->id }}"
                                    {{ old('shipto') == $dteLok->id ? 'selected' : '' }}>
                                    {{ $dteLok->lokasi_nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('shipto')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>                    
                    
                    {{-- Kategori ORDER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Order *
                        </label>
                        <select name="jenis_order" id="jenis_order"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="1" {{ old('jenis_order') == '1' ? 'selected' : '' }}>
                                Ritase
                            </option>
                            <option value="2" {{ old('jenis_order') == '2' ? 'selected' : '' }}>
                                Tonase
                            </option>
                        </select>

                        @error('jenis_order')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KODE UOM --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kode UoM *
                        </label>
                        <select name="uom_id" id="uom_id"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih UoM --</option>
                            @foreach($dtUom as $dteUom)
                                <option value="{{ $dteUom->uom_id }}"
                                    {{ old('uom_id') == $dteUom->uom_id ? 'selected' : '' }}>
                                    {{ $dteUom->uom_kode }}
                                </option>
                            @endforeach
                        </select>

                        @error('uom_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>                    

                    {{-- TON Qty --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Qty Order (TON) *
                        </label>
                        <input type="text"
                            name="ton_qty"
                            value="{{ old('ton_qty') }}"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">

                        @error('ton_qty')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- STATUS ORDER --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status *
                        </label>
                        <select name="order_status"
                            class="w-full rounded-md border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                            <option value="1" {{ old('order_status') == '1' ? 'selected' : '' }}>
                                New
                            </option>
                        </select>

                        @error('order_status')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>

            {{-- BUTTONS --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t">
                <a href="{{ url('/order') }}"
                    class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                    Kembali
                </a>

                <button type="submit"
                    class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
