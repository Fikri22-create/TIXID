<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        //cinema::all() -> mengambil semua data pada data model cinema (table cinema)
        //mengirim data dari controller ke blade -> compact()
        //isi compact() -> nama variable data yang akan dikirim
        //dimode
        return view('admin.cinema.index', data: compact('cinemas'));
    }

    public function datatables()
    {
        $cinema = Cinema::query();
        return DataTables::of($cinema)
        ->addIndexColumn()
        ->addColumn('btnActions', function($cinema){
            $btnEdit = ' <a href="'. route('admin.cinemas.edit', $cinema->id) .'" class="btn btn-secondary">Edit</a>';
            $btnDelete = '<form action="'. route('admin.cinemas.delete', $cinema->id) .'" method="POST">'.
                                csrf_field().
                                method_field('DELETE').'
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>';

            return '<div class="d-flex">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['btnActions'])
        ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil tambah data bioskop');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = cinema::find($id);
        //find() -> mencari data berdasarkan id
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        //where() -> mencari data, format where('nama_column, 'value')
        //sebelum update() -> wajib ada where() untuk mencari data yang akan di updatenya
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('gagal', 'Silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cinema = Cinemas::where('cinema_id', $id)->count();
        if ($cinema) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }
        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
    }

    public function exportExcel()
    {
        $fileCinema = 'data-bioskop.xlsx';
        return Excel::download(new CinemaExport, $fileCinema);
    }

    public function trash(){
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinemas.trash', compact('cinemaTrash'));
    }

    public function restore($id) {
        Cinema::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.cinemas.trash')->with('success', 'Berhasil mengembalikan data!');
    }

    public function delete_permanent($id) {
        Cinema::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect()->route('admin.cinemas.trash')->with('success', 'Berhasil menghapus data secara permanent!');
    }


    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view ('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        //whereHas('namerelasi, function ($q) (...)) : argumen 1 (nama relasi) wajib, argumen 2 (funct untuk filter pada relasi) optional
        //whereHas('name relasi')->Movie:whereHas('schedules') mengambil data film hanya yang memiliki relasi (memiliki data) schedules
        //whereHas('name relasi', function ($q){...})-> schedule:whereHas('movie', function ($q) {$q ->where('actived', 1); }) mengambil data schedules hanya yang memiliki relasi (memiliki data) movie dan nilai actived pada movienya 1
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function ($q){
            $q->where('actived', 1);
        })->get();
        return view ('schedule.cinema-schedules', compact('schedules'));
    }
}
