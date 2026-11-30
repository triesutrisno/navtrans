<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Customer;
use App\Models\Material;
use App\Models\Lokasi;
use App\Models\Uom;
use App\Models\Jenisorder;
use App\Models\Jenisfleet;
use App\Models\Nextnumber;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!hasMenuAccess(23, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

       
        $data = Order::with([
                'rcustomer', 
                #'rmaterial', 
                'rplant', 
                'rshipto', 
                'ruom', 
                #'rjnsorder', 
                'rjnsfleet'
            ])
            ->paginate(10);

        #dd($data);

        return view('order.index', [
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        if (!hasMenuAccess(23, 'mrr')) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses untuk melihat data dihalaman tersebut');
        }

        $data = Order::with([
                    'rcustomer', 
                    'rmaterial', 
                    'rplant', 
                    'rshipto', 
                    'ruom', 
                    'rjnsorder', 
                    'rjnsfleet'
                ])
                ->findOrFail($id);
        #dd($data);
        return view('order.detail', [
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!hasMenuAccess(23, 'mrc')) {
            return redirect('/order')
                ->with('error', 'Anda tidak memiliki akses untuk menambah data dihalaman tersebut');
        }

        $dtCustomer = Customer::whereNull('deleted_at')->where('customer_status','1')->orderBy('customer_nama')->get();
        $dtMaterial = Material::whereNull('deleted_at')->orderBy('material_nama')->get();
        $dtLokasi = Lokasi::whereNull('deleted_at')->where('lokasi_status','1')->orderBy('lokasi_nama')->get();
        $dtUom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();
        $dtjnsOrder = Jenisorder::whereNull('deleted_at')->orderBy('jns_order_id')->get();
        $dtjnsfleet = Jenisfleet::whereNull('deleted_at')->orderBy('jns_fleet_id')->get();
        
        $soNumber = $this->getNextSONumber('2','2026');
        //dd($soNumber);

        return view('order.create', [
            'dtCust' => $dtCustomer,
            'dtMat' => $dtMaterial,
            'dtLok' => $dtLokasi,
            'dtUom' => $dtUom,
            'dtjns' => $dtjnsOrder,
            'dtjnsfleet' => $dtjnsfleet,
            'soNumber' => $soNumber,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        #dd($request);
        $request->validate([
            'customer_id' => [
                'required',
            ],
            'material_id' => [
                'required',
            ],
            'uom_id' => [
                'required',
            ],
            'plant' => [
                'required',
            ],
            'shipto' => [
                'required',
            ],
            'jns_fleet_id' => [
                'required',
            ],
            'jns_order_id' => [
                'required',
            ],
            'order_number' => [
                'required',
                'max:15',
            ],
            'tgl_kirim' => [
                'required',
            ],
            'qty' => [
                'required',
            ],
        ], [
            'customer_id.required' => 'Customer wajib diisi',            
            'material_id.required' => 'Material wajib diisi',           
            'uom_id.required' => 'UoM wajib diisi',   
            'jns_order_id.required' => 'Jenis Order wajib diisi',  
            'jns_fleet_id.required' => 'Jenis Fleet wajib diisi',    
            'plant.required' => 'Plant wajib diisi',    
            'shipto.required' => 'Shipto wajib diisi',      
            'order_number.required' => 'No Order wajib diisi',  
            'order_number.max' => 'Tahun maksimal 15 karakter',    
            'tgl_kirim.required' => 'Tgl rencana Kirim wajib diisi',    
            'qty.required' => 'Qty wajib diisi',   
        ]);

        $tgl_expired = Carbon::parse($request->order_date)->addDays(14);

        Order::create([
            'customer_id' => $request->customer_id,
            'material_id' => $request->material_id,
            'uom_id' => $request->uom_id,
            'jns_order_id' => $request->jns_order_id,
            'plant' => $request->plant,
            'shipto' => $request->shipto,
            'jns_fleet_id' => $request->jns_fleet_id,
            'order_number' => $request->order_number,
            'order_date' => date('Y-m-d H:i:s'),
            'tgl_kirim' => $request->tgl_kirim,
            'tgl_rencana_kedatangan' => null,
            'tgl_expired' => $tgl_expired->format('Y-m-d'),
            'qty' => $request->qty,
            'ton_qty' => $request->ton_qty,
            'order_status' => $request->order_status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect('/order')
            ->with('success', 'Data Order berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!hasMenuAccess(23, 'mru')) {
            return redirect('order')
                ->with('error', 'Anda tidak memiliki akses untuk mengubah data dihalaman tersebut');
        }

        $data = Order::findOrFail($id);

        $dtCustomer = Customer::whereNull('deleted_at')->orderBy('customer_nama')->get();
        $dtMaterial = Material::whereNull('deleted_at')->orderBy('material_nama')->get();
        $dtLokasi = Lokasi::whereNull('deleted_at')->orderBy('lokasi_nama')->get();
        $dtUom = Uom::whereNull('deleted_at')->orderBy('uom_kode')->get();
        $dtJnsOrder = Jenisorder::whereNull('deleted_at')->orderBy('jns_order_id')->get();
        $dtJnsFleet = Jenisfleet::whereNull('deleted_at')->orderBy('jns_fleet_id')->get();

        return view('order.edit', [
            'data' => $data,
            'dtCust' => $dtCustomer,
            'dtMat' => $dtMaterial,
            'dtLok' => $dtLokasi,
            'dtUom' => $dtUom,
            'dtjns' => $dtJnsOrder,
            'dtjnsfleet' => $dtJnsFleet,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Order::findOrFail($id);
        
        $request->validate([
            'customer_id' => [
                'required',
            ],
            'material_id' => [
                'required',
            ],
            'uom_id' => [
                'required',
            ],
            'plant' => [
                'required',
            ],
            'shipto' => [
                'required',
            ],
            'jns_fleet_id' => [
                'required',
            ],
            'jns_order_id' => [
                'required',
            ],
            #'order_number' => [
            #    'required',
            #    'max:15',
            #],
            'tgl_kirim' => [
                'required',
            ],
            'qty' => [
                'required',
            ],
        ], [
            'customer_id.required' => 'Customer wajib diisi',            
            'material_id.required' => 'Material wajib diisi',           
            'uom_id.required' => 'UoM wajib diisi',   
            'jns_order_id.required' => 'Jenis Order wajib diisi',  
            'jns_fleet_id.required' => 'Jenis Fleet wajib diisi',    
            'plant.required' => 'Plant wajib diisi',    
            'shipto.required' => 'Shipto wajib diisi',      
            #'order_number.required' => 'No Order wajib diisi',  
            #'order_number.max' => 'Tahun maksimal 15 karakter',    
            'tgl_kirim.required' => 'Tgl rencana Kirim wajib diisi',    
            'qty.required' => 'Qty wajib diisi',   
        ]);
        
        $tgl_expired = Carbon::parse($request->order_date)->addDays(14);

        $data->update([
            'cutomer_id' => $request->cutomer_id,
            'material_id' => $request->material_id,
            'uom_id' => $request->uom_id,
            'jns_order_id' => $request->jns_order_id,
            'plant' => $request->plant,
            'shipto' => $request->shipto,
            'jns_fleet_id' => $request->jns_fleet_id,
            #'order_number' => $request->order_number,
            #'order_date' => $request->order_date,
            'tgl_kirim' => $request->tgl_kirim,
            'tgl_rencana_kedatangan' => null,
            'tgl_expired' => $tgl_expired->format('Y-m-d'),
            'qty' => $request->qty,
            'ton_qty' => $request->ton_qty,
            'order_status' => $request->order_status,
            'updated_by' => auth()->user()->id,
        ]);

        return redirect('/order')
            ->with('success', 'Data Order berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!hasMenuAccess(23, 'mrd')) {
            return redirect('order')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus data dihalaman tersebut');
        }

        $data = Order::findOrFail($id);
        $data->update([
            'flag_deleted' => '1',
            'deleted_by' => auth()->user()->id,
        ]);
        $data->delete();

        return redirect('/order')
            ->with('success', 'Data material berhasil dihapus!');
    }
    
    private function getNextSONumber($jnsOrder,$tahun)
    {
        return DB::transaction(function () use ($jnsOrder, $tahun) {

            $next = Nextnumber::with(['relasijnsorder'])
                ->whereNull('deleted_at')
                ->where('jns_order_id', $jnsOrder)
                ->where('tahun', $tahun)
                ->where('status', '1')
                ->lockForUpdate()
                ->first();

            if (!$next) {
                throw new \Exception('Next Number SO tidak ditemukan');
            }

            // Increment nomor
            $next->last_number_so += 1;
            $next->save();

            // Format nomor SO
            $soNumber = $next->relasijnsorder->prefix_order ."/".date("ym").
                        str_pad($next->last_number_so, 6, '0', STR_PAD_LEFT);
            
            //dd($soNumber);

            return $soNumber;
        });
    }
}
