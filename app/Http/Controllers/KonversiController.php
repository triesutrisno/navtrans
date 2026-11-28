<?php

namespace App\Http\Controllers;

use App\Models\Konversi;
use App\Models\Uom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KonversiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(20, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

       
        $data = Konversi::with(['relasiwithuom', 'relasiwithuom2'])
            ->paginate(10);

        #dd($data);

        return view('konversi.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(20, 'mrc')) {
            return redirect('/konversi')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        $uom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();
        
        return view('konversi.create', compact('uom'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'uom_id' => [
                'required',
                #'different:uom_id_konversi',
            ],
             'uom_id_konversi' => [
                'required',
                Rule::unique('m_konversi', 'uom_id_konversi')
                ->where(function ($query) use ($request) {
                    return $query->where('uom_id', $request->uom_id);
                }),
            ],
            'uom_nilai_konversi' => [
                'required',
            ],
            'konversi_status' => [
                'required',
            ],
        ], [
            'uom_id.required' => 'Kode UoM wajib diisi',            
            #'uom_id.different' => 'Kombinasi Kode UoM dan Kode UoM Konversi sudah digunakan',
            'uom_id_konversi.required' => 'Nama UoM Konversi wajib diisi',
            'uom_id_konverrsi.unique' => 'Kombinasi Kode UoM dan Kode UoM Konversi sudah digunakan',
            'uom_nilai_konversi.required' => 'Nilai Konversi wajib diisi',
            'konversi_status.required' => 'Status fleet wajib diisi',
        ]);

        Konversi::create([
            'uom_id' => $request->uom_id,
            'uom_id_konversi' => $request->uom_id_konversi,
            'uom_nilai_konversi' => $request->uom_nilai_konversi,
            'konversi_status' => $request->konversi_status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/konversi')
            ->with('success', 'Data Konversi UoM berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(20, 'mru')) {
            return redirect('konversi')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Konversi::findOrFail($id);

        $uom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();

        return view('konversi.edit', compact('data', 'uom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Konversi::findOrFail($id);

        $request->validate([
            'uom_id' => [
                'required',
            ],
            'uom_id_konversi' => [
                'required',
                Rule::unique('m_konversi', 'uom_id_konversi')
                    ->where(function ($query) use ($request) {
                        return $query->where('uom_id', $request->uom_id);
                    })
                    ->ignore($id, 'konversi_id'),
            ],
            'uom_nilai_konversi' => [
                'required',
            ],
            'konversi_status' => [
                'required'
            ],
        ], [
            'uom_id.required' => 'Kode UoM wajib diisi',
            'uom_id.unique' => 'Nama UoM sudah digunakan',
            'uom_id_konversi.required' => 'Kode UoM Konversi wajib diisi',
            'uom_id_konversi.unique' => 'Nama UoM sudah digunakan',
            'uom_nilai_konversi.required' => 'Nilai Konversi wajib diisi',
            'konversi_status.required' => 'Status Konversi wajib diisi',
        ]);


        $data->update([
            'uom_id' => $request->uom_id,
            'uom_id_konversi' => $request->uom_id_konversi,
            'uom_nilai_konversi' => $request->uom_nilai_konversi,
            'konversi_status' => $request->konversi_status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/konversi')
            ->with('success', 'Data Uom Konversi berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(20, 'mrd')) {
            return redirect('konversi')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Konversi::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/konversi')
            ->with('success', 'Data Uom Konversi berhasil dihapus!');
    }
}
