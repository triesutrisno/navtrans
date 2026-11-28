<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Uom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(21, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

       
        $data = Material::with(['relasiwithuom'])
            ->paginate(10);

        #dd($data);

        return view('material.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(21, 'mrc')) {
            return redirect('/material')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        $uom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();
        
        return view('material.create', compact('uom'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'uom_id' => [
                'required',
            ],
             'material_kode' => [
                'required',
                'max:10',
                Rule::unique('m_material', 'material_kode')
                    ->whereNull('deleted_at'),
            ],
            'material_nama' => [
                'required',
                'max:100',
            ],
            'material_status' => [
                'required',
            ],
        ], [
            'uom_id.required' => 'UoM wajib diisi',            
            'material_kode.required' => 'Kode Material wajib diisi',
            'material_kode.max' => 'Kode Material maksimal 10 karakter',
            'material_kode.unique' => 'Kode Material sudah digunakan',
            'material_nama.required' => 'Nama Material wajib diisi',
            'material_nama.max' => 'Nama Material maksimal 100 karakter',
            'material_status.required' => 'Status Material wajib diisi',
        ]);

        Material::create([
            'uom_id' => $request->uom_id,
            'material_kode' => $request->material_kode,
            'material_nama' => $request->material_nama,
            'material_status' => $request->material_status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/material')
            ->with('success', 'Data Material berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(21, 'mru')) {
            return redirect('material')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Material::findOrFail($id);

        $uom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();

        return view('material.edit', compact('data', 'uom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Material::findOrFail($id);

        $request->validate([
            'uom_id' => [
                'required',
            ],
            'material_kode' => [
                'required',
                'max:10',
                Rule::unique('m_material', 'material_kode')
                    ->ignore($id, 'material_id')
                    ->whereNull('deleted_at')
            ],
            'material_nama' => [
                'required',
                'max:100',
            ],
            'material_status' => [
                'required'
            ],
        ], [
            'uom_id.required' => 'UoM wajib diisi',            
            'material_kode.required' => 'Kode Material wajib diisi',
            'material_kode.max' => 'Kode Material maksimal 10 karakter',
            'material_kode.unique' => 'Kode Material sudah digunakan',
            'material_nama.required' => 'Nama Material wajib diisi',
            'material_nama.max' => 'Nama Material maksimal 100 karakter',
            'material_status.required' => 'Status Material wajib diisi',
        ]);


        $data->update([
            'uom_id' => $request->uom_id,
            'material_kode' => $request->material_kode,
            'material_nama' => $request->material_nama,
            'material_status' => $request->material_status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/material')
            ->with('success', 'Data Material berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(21, 'mrd')) {
            return redirect('material')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Material::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/material')
            ->with('success', 'Data material berhasil dihapus!');
    }
}
