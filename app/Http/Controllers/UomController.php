<?php

namespace App\Http\Controllers;

use App\Models\Uom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(19, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

        $data = Uom::orderBy('uom_id')
            ->paginate(10);

        return view('uom.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(19, 'mrc')) {
            return redirect('/uom')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        return view('uom.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'uom_kode' => [
                'required',
                'max:10',
                Rule::unique('m_uom', 'uom_kode')
                    ->whereNull('deleted_at')
            ],
            'uom_nama' => [
                'required',
                'max:100',
                Rule::unique('m_uom', 'uom_nama')
                    ->whereNull('deleted_at')
            ],
            'uom_status' => [
                'required',
                'max:100'
            ],
        ], [
            'uom_kode.required' => 'Kode UoM wajib diisi',
            'uom_kode.max' => 'Kode UoM maksimal 10 karakter',
            'uom_kode.unique' => 'Kode UoM sudah digunakan',
            'uom_nama.required' => 'Nama UoM wajib diisi',
            'uom_nama.max' => 'Nama UoM maksimal 100 karakter',
            'uom_nama.unique' => 'Nama UoM sudah digunakan',
            'uom_status.required' => 'Status UoM wajib diisi',
        ]);

        Uom::create([
            'uom_kode' => $request->uom_kode,
            'uom_nama' => $request->uom_nama,
            'uom_status' => $request->uom_status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/uom')
            ->with('success', 'Data UoM berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(19, 'mru')) {
            return redirect('/uom')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Uom::findOrFail($id);

        return view('uom.edit', [
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Uom::findOrFail($id);

        $request->validate([
            'uom_kode' => [
                'required',
                'max:10',
                Rule::unique('m_uom', 'uom_kode')
                    ->ignore($id, 'uom_id')
                    ->whereNull('deleted_at')
            ],
            'uom_nama' => [
                'required',
                'max:100',
                Rule::unique('m_uom', 'uom_nama')
                    ->ignore($id, 'uom_id')
                    ->whereNull('deleted_at')
            ],
            'uom_status' => [
                'required',
                'max:100'
            ],
        ], [
            'uom_kode.required' => 'Kode UoM wajib diisi',
            'uom_kode.max' => 'Kode UoM maksimal 10 karakter',
            'uom_kode.unique' => 'Kode UoM sudah digunakan',
            'uom_nama.required' => 'Nama UoM wajib diisi',
            'uom_nama.max' => 'Nama UoM maksimal 100 karakter',
            'uom_nama.unique' => 'Nama UoM sudah digunakan',
            'uom_status.required' => 'Status wajib diisi',
        ]);


        $data->update([
            'uom_kode' => $request->uom_kode,
            'uom_nama' => $request->uom_nama,
            'uom_status' => $request->uom_status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/uom')
            ->with('success', 'Data Uom berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(19, 'mrd')) {
            return redirect('/uom')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Uom::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/uom')
            ->with('success', 'Data Uom berhasil dihapus!');
    }
}
