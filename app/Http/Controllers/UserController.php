<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\returnArgument;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    public function datatables()
    {
        $user = User::whereIn('role', ['admin', 'staff'])->get();
        return DataTables::of($user)
        ->addIndexColumn()
        ->addColumn('role', function($user){
            if ($user->role == 'admin') {
                 return '<span class="badge badge-success">admin</span>';
            } elseif ($user->role == 'staff') {
                return '<span class="badge badge-secondary">staff</span>';
            }
        })
        ->addColumn('btnActions', function($user){
            $btnEdit = '<a href="'.route('admin.users.edit', $user->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = ' <form action="'. route('admin.users.delete', $user->id).'" method="POST">'.
                                csrf_field().
                                method_field('DELETE').'
                                <button class="btn btn-danger">Hapus</button>
                            </form>';
                            return '<div class="d-flex">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['role', 'btnActions'])
        ->make(true);
    }


    public function register(Request $request)
    {
        // Request $request : mengambil value request/input
        //dd() : debuging, cek data dalam proses
        //dd($request->all());

        //validasi
        $request->validate([
            //format : 'name_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            //email:dns memastikan email valid
            'email' => 'required|email:dns',
            'password' => 'required'
        ], [
            // custom pesan
            // format name : 'name_input.validasi' => 'pesan error'
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
            'email.required' => 'email wajib diisi',
            'email.email' => 'email diisi dengan data valid',
            'password.required' => 'password wajib diisi',
        ]);

        //eloquent (fungsi model) tambah data baru : create ([])
        $createData = User::create([
            //'column' => $request->name_input
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            //enkripsi data : merubah menjadi karakter acak,tidak ada yang bisa tau isi datanya : Hash::make()
            'password' => Hash::make($request->password),
            //role diisi langsung sebagai user agar tida bisa menjadi admin/staff bagi pendaftar akun
            'role' => 'user'
        ]);

        if ($createData) {
            //redirect() perpindahan halaman, route() name route yang akan dipanggil
            //with() mengirim data session
            return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silahkan login!');
        }else {
            //back() kembali ke halaman sebelumnya yang dia akses
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi.');
        }
    }
        public function loginAuth(Request $request)
        {
            $request->validate([
                'email' => 'required',
                'password' => 'required'
            ], [
                'email.required' => 'Email harus diisi',
                'password.required' => 'Password harus diisi',
            ]);
            //menyimpannn data yang akan diverifikasi
            $data = $request->only(['email','password']);
            // Auth ::attempt()->verifikasi kecocokan email-pw atau username-pw
            if (Auth::attempt($data)) {
                if (Auth::user()->role == 'admin'){
                    return redirect()->route('admin.dashboard')->with('success', 'berhasil login!');
                }elseif (Auth::user()->role == 'staff'){
                    return redirect()->route('staff.dashboard')->with('suscces', 'berhasil login!');
                }else
                return redirect()->route('home')->with('success','Berhasil login!');
            } else {
                return redirect()->back()->with('error', 'Gagal pastikan email dan password benar!');
            }
        }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda sudah Logout! silahkan login kembali untuk akses lengkap');
    }
    /**
     * Display a listing of the resource.
     * @return void
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'Nama diisi minimal 3 karakter',
            'email.required' => 'email wajib diisi',
            'email.email' => 'email diisi dengan data valid',
            'password.required' => 'password wajib diisi',
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);
        if ($createData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil tambah data staff');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }


    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::find($id);
        //find() -> mencari data berdasarkan id
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'Nama diisi minimal 3 karakter',
            'email.required' => 'email wajib diisi',
            'email.email' => 'email diisi dengan data valid',
        ]);

       $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil update data staff');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data staff!');
    }

    public function exportExcel()
    {
        $fileUser = 'data-pengguna.xlsx';
        return Excel::download(new UserExport, $fileUser);
    }


     public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        User::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.users.trash')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        User::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect()->route('admin.users.trash')->with('success', 'Berhasil menghapus data secara permanen!');
    }

}
