<?php

namespace App\Http\Controllers;

use App\Models\Jenisfleet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisfleetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(17, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

        $data = Jenisfleet::orderBy('jns_fleet_id')
            ->paginate(10);

        return view('jenisfleet.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(17, 'mrc')) {
            return redirect('/jenisfleet')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        return view('jenisfleet.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jns_fleet_kode' => [
                'required',
                'max:10',
                Rule::unique('jenis_fleet', 'jns_fleet_kode')
                    ->whereNull('deleted_at')
            ],
            'jns_fleet_nama' => [
                'required',
                'max:100',
                Rule::unique('jenis_fleet', 'jns_fleet_nama')
                    ->whereNull('deleted_at')
            ],
            'jns_fleet_tonase' => [
                'required',
                'max:100'
            ],
        ], [
            'jns_fleet_kode.required' => 'Kode jenis fleet wajib diisi',
            'jns_fleet_kode.max' => 'Kode jenis fleet maksimal 10 karakter',
            'propinsi_kode.unique' => 'Kode jenis fleet sudah digunakan',
            'jns_fleet_nama.required' => 'Nama jenis fleet wajib diisi',
            'jns_fleet_nama.max' => 'Nama jenis fleet maksimal 100 karakter',
            'jns_fleet_nama.unique' => 'Nama jenis fleet sudah digunakan',
            'jns_fleet_tonase.required' => 'Tonase jenis fleet wajib diisi',
            'jns_fleet_tonase.max' => 'Tonase jenis fleet maksimal 100 karakter',
        ]);

        Jenisfleet::create([
            'jns_fleet_kode' => $request->jns_fleet_kode,
            'jns_fleet_nama' => $request->jns_fleet_nama,
            'jns_fleet_tonase' => $request->jns_fleet_tonase,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/jenisfleet')
            ->with('success', 'Data jenis fleet berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(17, 'mru')) {
            return redirect('/jenisfleet')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Jenisfleet::findOrFail($id);

        return view('jenisfleet.edit', [
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Jenisfleet::findOrFail($id);

        $request->validate([
            'jns_fleet_kode' => [
                'required',
                'max:10',
                Rule::unique('jenis_fleet', 'jns_fleet_kode')
                    ->ignore($id, 'jns_fleet_id')
                    ->whereNull('deleted_at')
            ],
            'jns_fleet_nama' => [
                'required',
                'max:100',
                Rule::unique('jenis_fleet', 'jns_fleet_nama')
                    ->ignore($id, 'jns_fleet_id')
                    ->whereNull('deleted_at')
            ],
            'jns_fleet_tonase' => [
                'required',
                'max:100'
            ],
        ], [
            'jns_fleet_kode.required' => 'Kode jenis fleet wajib diisi',
            'jns_fleet_kode.max' => 'Kode jenis fleet maksimal 10 karakter',
            'propinsi_kode.unique' => 'Kode jenis fleet sudah digunakan',
            'jns_fleet_nama.required' => 'Nama jenis fleet wajib diisi',
            'jns_fleet_nama.max' => 'Nama jenis fleet maksimal 100 karakter',
            'jns_fleet_nama.unique' => 'Nama jenis fleet sudah digunakan',
            'jns_fleet_tonase.required' => 'Tonase jenis fleet wajib diisi',
            'jns_fleet_tonase.max' => 'Tonase jenis fleet maksimal 100 karakter',
        ]);


        $data->update([
            'jns_fleet_kode' => $request->jns_fleet_kode,
            'jns_fleet_nama' => $request->jns_fleet_nama,
            'jns_fleet_tonase' => $request->jns_fleet_tonase,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/jenisfleet')
            ->with('success', 'Data jenis fleet berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(17, 'mrd')) {
            return redirect('/jenisfleet')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Jenisfleet::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/jenisfleet')
            ->with('success', 'Data jenis fleet berhasil dihapus!');
    }
}
