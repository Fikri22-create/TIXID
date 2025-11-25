<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Models\Schedule;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;


class MovieController extends Controller
{
    /**
     * Display a listing of the resourcej
     */
    public function index()
    {
        $movies = Movie::all();

        return view('admin.movie.index', compact('movies'));
    }

    public function datatables()
    {
        //jika ada yang diambil tidak ada relasi gunakan query() untuk menyiapkan, jika ada relasi gunakan with(['schedules])
        //query() : menyiapkan query eloquent model untuk dipake di datatables
        $movie = Movie::query();
        //of() : mengambil query eloquent dari model yang akan diproses datanya
        return DataTables::of($movie)
        //memunculkan angka 1-dst ditable
        ->addIndexColumn()
        //addcolumn('', function) : membuat column, menyajikan data selain data asli dari db
        ->addColumn('imgPoster', function($movie){
            $imgUrl = asset('storage/' . $movie->poster);
            return '<img src="'. $imgUrl . '" width="120">';
        })
        ->addColumn('activeBadge', function($movie) {
            if ($movie->actived == 1 ) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary"Non-Aktif</span>';
            }
        })
        ->addColumn('btnActions', function($movie){
            $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal('. json_encode($movie) .')\'>Detail</button>';
            $btnEdit = '<a href="'.route('admin.movies.edit', $movie->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = ' <form action="'. route('admin.movies.delete', $movie->id).'" method="POST">'.
                                csrf_field().
                                method_field('DELETE').'
                                <button class="btn btn-danger">Hapus</button>
                            </form>';
                            if ($movie['actived'] == 1) {
                                $btnNonAktif = '<form action="'. route('admin.movies.nonaktif', $movie['id']).'" method="POST">'.
                                csrf_field().
                                method_field('PATCH').'
                                <button class="btn btn-danger">Non-Aktif</button>
                            </form>';
                            } else {
                                $btnNonAktif = '';
                            }
                            return '<div class="d-flex">'. $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        //daftarkan nama dari addColumn untuk dipanggil di JS datatables nya
        ->rawColumns(['imgPoster', 'activeBadge', 'btnActions'])
        //ubah query jadi json agar bisa dibaca JS datatables
        ->make(true);
    }

    public function home()
    {
        // where() -> untuk mencari data, format yang digunakan where ('field", 'operator', 'value')
        // get( -> ,mengambil semua data menghasilkan filter
        // first() -> mengambil satu data pertama hasl filter
        // paginate () -> membagi data menjadi beberapa halaman
        // orderBy( -> mengurutkan data, formatnya orderBy('field', 'type)
        // type ASC -> menurutkan A-Z atau 0-9 atau terlama ke terbaru
        // type DESC -> mengurutkan Z-A atau 9-0 atau terbaru ke terlama
        // limit() -> mengambil adat dengan jumlah tertentu formatnya limit (angka)
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->limit(4)->get();

        return view('home', compact('movies'));
    }

    public function homeMovies(Request $request)
    {
        //pengambilan data dari input form search
        //name inputnya name="search_movie"
        $nameMovie = $request->search_movie;
        //jika nameMovie (input search diisi, tidak kosong)
        if ($nameMovie != "") {
            //LIKE : mencari data yang mirip atau mengandung teks yang diminta
            // % depan : mencari kata belakang, % belakang : mencari kata depan, % depan belakang mencari dari kata depan belakang
            //kenapa pake titik? karena untuk concat
            $movies = Movie::where('title', 'LIKE', '%'.$nameMovie.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        $sortirHarga = $request->sortirHarga; // mengambil ? bisa dengan request $request

        if ($sortirHarga) {
            //with(['namerelasi' => function($q) {...}]) : melakukan filter di relasi
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q)
            use($sortirHarga) {
                // $q mewakilkan query yang artinya model schedule
                //karna $sortirHarga ada diluar function (q) jadi import pake use()
                $q->orderBy('price', $sortirHarga);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with('schedules', 'schedules.cinema')->first();
        }

        $sortirAlfabet = $request->sortirAlfabet;
        if ($sortirAlfabet == 'ASC') {
            //karena alfabet dari nama cinema, cinema di 'schedule.cinema' (cinema relasi ke dua) jadi gunakan collection untuk mengurutkannya
            // $movie -> schedules : mengambil dari $movie diatas bagian data schedules nya
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                //sortBy : mengurutkan collection (hasil pengambilan data) secara ASC
                //Diurutkan berdasarkan data di return (data name dari cinema, cinema dari relasi schedule)
                return $schedule->cinema->name;
            })->values();//ambil ulang data hasil sortir : values()
        } elseif ($sortirAlfabet == 'DESC') {
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }


	//karena cinema relasi adanya di schedules, jadi with nya schedules.cinema (pake titik)
	// ambil satu film : first()
	    return view('schedule.detail', compact('movie'));
    }

    public function activate($id)
    {
        $movie = movie::find($id);
        $movie->actived = !$movie->actived;
        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Status film berhasil di ubah!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'poster.required' => 'Poster harus diupload',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis diisi minimal 10 karakter',
        ]);

        $poster = $request->file('poster');
        $namaFile = rand(1, 10).'-poster.'.$poster->getClientOriginalExtension();
        $path = $poster->storeAs('posters', $namaFile, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1,
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil membuat data');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);

        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'poster' => 'nullable|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis diisi minimal 10 karakter',
        ]);

        $movie = Movie::findOrFail($id);

        // cek jika ada poster baru
        if ($request->file('poster')) {
            $posterSebelumnya = storage_path('app/public/'.$movie['poster']);
            if (file_exists($posterSebelumnya)) {
                unlink($posterSebelumnya);
            }
            $poster = $request->file('poster');
            $namaFile = rand(1, 10).'-poster.'.$poster->getClientOriginalExtension();
            $path = $poster->storeAs('posters', $namaFile, 'public');
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'age_rating' => $request->age_rating,
            'director' => $request->director,
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1,
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah data!');
        }
    }

    /*
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $schedules = schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }

       $movie = Movie::find($id);
       if($movie->poster && storage::disk('public')->exists($movie->poster)){
            storage::disk('public')->delete($movie->poster);
       }
       $movie->delete();
       return redirect()->route('admin.movies.index')->with('success', 'berhasil menghapus data');
    }


    public function exportExcel()
    {
        //nama file yang akan terunduh
        $fileMovie = 'data-film.xlsx';
        //proses download :
        return Excel::download(new MovieExport, $fileMovie);
    }

     public function trash(){
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movies.trash', compact('movieTrash'));
    }

    public function restore($id) {
        Movie::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.movies.trash')->with('success', 'Berhasil mengembalikan data!');
    }

    public function delete_permanent($id) {
        Movie::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect()->route('admin.movies.trash')->with('success', 'Berhasil menghapus data secara permanent!');
    }

    public function chart() {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        // yang diperlukan jumlah data, gunakan count untuk menghitungnya
        $data = [$movieActive. $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
}
