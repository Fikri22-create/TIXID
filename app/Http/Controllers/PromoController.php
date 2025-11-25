<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function datatables()
    {
        $promo = Promo::query();
        return DataTables::of($promo)
        ->addIndexColumn()
        ->editColumn('discount', function($promo){
            return $promo->type == 'percent'
                ? $promo->discount . '%'
                : 'Rp ' . number_format($promo->discount, 0, ',', '.');
            })

        ->addColumn('btnActions', function($promo){
            $btnEdit = '<a href="'.route('staff.promos.edit', $promo->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = ' <form action="'. route('staff.promos.delete', $promo->id).'" method="POST">'.
                                csrf_field().
                                method_field('DELETE').'
                                <button class="btn btn-danger">Hapus</button>
                            </form>';
                            return '<div class="d-flex">'. $btnEdit . $btnDelete .'</div>';
        })
        ->rawColumns(['btnActions', 'discount'])
        ->make(true);
    }


    public function index()
    {
        $promos = Promo::all();

        return view('staff.promo.index', compact('promos'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'promo_code' => 'required|string|max:255|unique:promos,promo_code',
        'type'       => 'required|in:percent,rupiah',
        'discount'   => [
            'required',
            'numeric',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->type === 'percent' && $value > 100) {
                    $fail('Diskon persen tidak boleh lebih dari 100%.');
                }
                if ($request->type === 'rupiah' && $value < 1000) {
                    $fail('Diskon rupiah tidak boleh kurang dari 1000.');
                }
            },
        ],
    ]);

    Promo::create([
        'promo_code' => $request->promo_code,
        'type'       => $request->type,
        'discount'   => $request->discount,
        'actived'    => 1,
    ]);

    return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan!');
}


    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);

        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'promo_code' => 'required|string|max:255|unique:promos,promo_code,'.$id,
        'type'       => 'required|in:percent,rupiah',
        'discount'   => [
            'required',
            'numeric',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->type === 'percent' && $value > 100) {
                    $fail('Diskon persen tidak boleh lebih dari 100%.');
                }
                if ($request->type === 'rupiah' && $value < 1000) {
                    $fail('Diskon rupiah tidak boleh kurang dari 1000.');
                }
            },
        ],
    ]);

    $promo = Promo::findOrFail($id);

    $promo->update([
        'promo_code' => $request->promo_code,
        'type'       => $request->type,
        'discount'   => $request->discount,
    ]);

    return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus Data Promo');
    }

    public function exportExcel()
    {
        $filePromo ='data-promo.xlsx';
        return Excel::download(new PromoExport, $filePromo);
    }

}
