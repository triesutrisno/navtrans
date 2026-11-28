<?php

namespace App\Http\Controllers;

use App\Models\Nextnumber;
use App\Models\Jenisorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NextnumberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(26, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

       
        $data = Nextnumber::with(['relasijnsorder'])
            ->paginate(10);


        return view('nextnumber.index', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(26, 'mrc')) {
            return redirect('/nextnumber')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        $jnsorder = Jenisorder::whereNull('deleted_at')->orderBy('jns_order_id')->get();
        
        return view('nextnumber.create', compact('jnsorder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jns_order_id' => [
                'required',
            ],
            'tahun' => [
                'required',
                'max:4',
                Rule::unique('next_number', 'tahun')
                ->where(function ($query) use ($request) {
                    return $query->where('jns_order_id', $request->jns_order_id);
                }),
            ],
            'last_number_so' => [
                'required',
            ],
            'last_number_shipment' => [
                'required',
            ],
            'status' => [
                'required',
            ],
        ], [
            'jns_order_id.required' => 'Jenis Order wajib diisi',            
            'tahun.unique' => 'Kombinasi Jenis Order dan Tahun sudah digunakan',
            'tahun.required' => 'Tahun wajib diisi',
            'tahun.max' => 'Tahun maksimal 4 karakter',
            'last_number_so.required' => 'Last Number Order wajib diisi',
            'last_number_shipment.required' => 'Last Number Shipment wajib diisi',
            'status.required' => 'Status wajib diisi',
        ]);

        Nextnumber::create([
            'jns_order_id' => $request->jns_order_id,
            'tahun' => $request->tahun,
            'last_number_so' => $request->last_number_so,
            'last_number_shipment' => $request->last_number_shipment,
            'status' => $request->status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/nextnumber')
            ->with('success', 'Data Next Number berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(26, 'mru')) {
            return redirect('Nextnumber')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Nextnumber::findOrFail($id);

        $jnsorder = Jenisorder::whereNull('deleted_at')->orderBy('jns_order_id')->get();

        return view('nextnumber.edit', compact('data', 'jnsorder'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Nextnumber::findOrFail($id);

        $request->validate([                       
            'jns_order_id' => [
                'required',
            ],
            'tahun' => [
                'required',
                'max:4',
                Rule::unique('next_number', 'jns_order_id')
                    ->where(function ($query) use ($request) {
                        return $query->where('jns_order_id', $request->jns_order_id);
                    })
                    ->ignore($id, 'next_id'),
            ],
            'last_number_so' => [
                'required',
            ],
            'last_number_shipment' => [
                'required',
            ],
            'status' => [
                'required',
            ],
        ], [
            'jns_order_id.required' => 'Jenis Order wajib diisi',            
            'jns_order_id.different' => 'Kombinasi Jenis Order dan Tahun sudah digunakan',
            'tahun.required' => 'Tahun wajib diisi',
            'tahun.max' => 'Tahun maksimal 4 karakter',
            'last_number_so.required' => 'Last Number Order wajib diisi',
            'last_number_shipment.required' => 'Last Number Shipment wajib diisi',
            'status.required' => 'Status wajib diisi',
        ]);


        $data->update([
            'jns_order_id' => $request->jns_order_id,
            'tahun' => $request->tahun,
            'last_number_so' => $request->last_number_so,
            'last_number_shipment' => $request->last_number_shipment,
            'status' => $request->status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/nextnumber')
            ->with('success', 'Data Nextnumber berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(26, 'mrd')) {
            return redirect('Nextnumber')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Nextnumber::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/nextnumber')
            ->with('success', 'Data Nextnumber berhasil dihapus!');
    }
}
