<?php

namespace App\Http\Controllers;

use App\Models\Jenisorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisorderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(25, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

        $data = Jenisorder::orderBy('jns_order_id')
            ->paginate(10);

        return view('jenisorder.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(25, 'mrc')) {
            return redirect('/jnsorder')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        return view('jenisorder.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jns_order_kode' => [
                'required',
                'max:10',
                Rule::unique('jenis_order', 'jns_order_kode')
                    ->whereNull('deleted_at')
            ],
            'jns_order_nama' => [
                'required',
                'max:100',
                Rule::unique('jenis_order', 'jns_order_kode')
                    ->whereNull('deleted_at')
            ],
            'prefix_order' => [
                'required',
                'max:3',
                Rule::unique('jenis_order', 'prefix_order')
                    ->whereNull('deleted_at')
            ],
            'prefix_shipment' => [
                'required',
                'max:2',
                Rule::unique('jenis_order', 'prefix_shipment')
                    ->whereNull('deleted_at')
            ],
            'jns_order_status' => [
                'required',
                'max:100'
            ],
        ], [
            'jns_order_kode.required' => 'Kode Jenis Order wajib diisi',
            'jns_order_kode.max' => 'Kode Jenis Order maksimal 10 karakter',
            'jns_order_kode.unique' => 'Kode Jenis Order sudah digunakan',
            'jns_order_nama.required' => 'Nama Jenis Order wajib diisi',
            'jns_order_nama.max' => 'Nama Jenis Order maksimal 100 karakter',
            'jns_order_nama.unique' => 'Nama Jenis Order sudah digunakan',
            'prefix_order.required' => 'Prefix Order wajib diisi',
            'prefix_order.max' => 'Kode Prefix Order maksimal 3 karakter',
            'prefix_shipment.required' => 'Prefix Shipment wajib diisi',
            'prefix_shipment.max' => 'Kode Prefix Shipment maksimal 2 karakter',
            'jns_order_status.required' => 'Status Jenis Order wajib diisi',
        ]);

        Jenisorder::create([
            'jns_order_kode' => $request->jns_order_kode,
            'jns_order_nama' => $request->jns_order_nama,
            'jns_order_keterangan' => $request->jns_order_keterangan,
            'prefix_order' => $request->prefix_order,
            'prefix_shipment' => $request->prefix_shipment,
            'jns_order_status' => $request->jns_order_status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/jnsorder')
            ->with('success', 'Data Jenis Order berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(25, 'mru')) {
            return redirect('/jnsorder')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Jenisorder::findOrFail($id);

        return view('jenisorder.edit', [
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Jenisorder::findOrFail($id);

        $request->validate([
            'jns_order_kode' => [
                'required',
                'max:10',
                Rule::unique('jenis_order', 'jns_order_kode')
                    ->ignore($id, 'jns_order_id')
                    ->whereNull('deleted_at')
            ],
            'jns_order_nama' => [
                'required',
                'max:100',
                Rule::unique('jenis_order', 'jns_order_nama')
                    ->ignore($id, 'jns_order_id')
                    ->whereNull('deleted_at')
            ],
            'prefix_order' => [
                'required',
                'max:3',
                Rule::unique('jenis_order', 'prefix_order')
                    ->ignore($id, 'jns_order_id')
                    ->whereNull('deleted_at')
            ],
            'prefix_shipment' => [
                'required',
                'max:2',
                Rule::unique('jenis_order', 'prefix_shipment')
                    ->ignore($id, 'jns_order_id')
                    ->whereNull('deleted_at')
            ],
            'jns_order_status' => [
                'required',
            ],
        ], [
            'jns_order_kode.required' => 'Kode Jenis Order wajib diisi',
            'jns_order_kode.max' => 'Kode Jenis Order maksimal 10 karakter',
            'jns_order_kode.unique' => 'Kode Jenis Order sudah digunakan',
            'jns_order_nama.required' => 'Nama Jenis Order wajib diisi',
            'jns_order_nama.max' => 'Nama Jenis Order maksimal 100 karakter',
            'jns_order_nama.unique' => 'Nama Jenis Order sudah digunakan',
            'prefix_order.required' => 'Prefix Order wajib diisi',
            'prefix_order.max' => 'Kode Prefix Order maksimal 3 karakter',
            'prefix_shipment.required' => 'Prefix Shipment wajib diisi',
            'prefix_shipment.max' => 'Kode Prefix Shipment maksimal 2 karakter',
            'jns_order_status.required' => 'Status wajib diisi',
        ]);


        $data->update([
            'jns_order_kode' => $request->jns_order_kode,
            'jns_order_nama' => $request->jns_order_nama,
            'jns_order_keterangan' => $request->jns_order_keterangan,
            'prefix_order' => $request->prefix_order,
            'prefix_shipment' => $request->prefix_shipment,
            'jns_order_status' => $request->jns_order_status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/jnsorder')
            ->with('success', 'Data Jenis Order berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(25, 'mrd')) {
            return redirect('/jnsorder')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Jenisorder::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/jnsorder')
            ->with('success', 'Data Type Order berhasil dihapus!');
    }
}
