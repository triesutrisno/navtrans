<?php

namespace App\Http\Controllers;

use App\Models\Jenissim;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenissimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(18, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

        $data = Jenissim::orderBy('jns_sim_id')
            ->paginate(10);

        return view('jenissim.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(18, 'mrc')) {
            return redirect('/jenisfleet')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        return view('jenissim.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jns_sim_nama' => [
                'required',
                'max:20',
                Rule::unique('jenis_sim', 'jns_sim_nama')
                    ->whereNull('deleted_at')
            ],
        ], [
            'jns_sim_nama.required' => 'Nama jenis sim wajib diisi',
            'jns_sim_nama.max' => 'Nama jenis sim maksimal 20 karakter',
            'jns_sim_nama.unique' => 'Nama jenis sim sudah digunakan',
        ]);

        Jenissim::create([
            'jns_sim_nama' => $request->jns_sim_nama,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/jenissim')
            ->with('success', 'Data jenis sim berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(18, 'mru')) {
            return redirect('/jenissim')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Jenissim::findOrFail($id);

        return view('jenissim.edit', [
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Jenissim::findOrFail($id);

        $request->validate([
            'jns_sim_nama' => [
                'required',
                'max:20',
                Rule::unique('jenis_sim', 'jns_sim_nama')
                    ->ignore($id, 'jns_sim_id')
                    ->whereNull('deleted_at')
            ],
        ], [
            'jns_sim_nama.required' => 'Nama jenis sim wajib diisi',
            'jns_sim_nama.max' => 'Nama jenis sim maksimal 10 karakter',
            'jns_sim_nama.unique' => 'Nama jenis sim sudah digunakan',
        ]);


        $data->update([
            'jns_sim_nama' => $request->jns_sim_nama,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/jenissim')
            ->with('success', 'Data jenis sim berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(18, 'mrd')) {
            return redirect('/jenissim')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Jenissim::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/jenissim')
            ->with('success', 'Data jenis sim berhasil dihapus!');
    }
}
