<?php

namespace App\Http\Controllers\admin;
use App\Models\Dosen;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class homecontroller extends Controller
{
    //Pengguna
     public function lihat_pengguna(){
            $data_user = User::with('user')->get();
            return view ('admin/data_user', compact('data_user'));
    }
    public function tambah_pengguna(){
         $data_dosen = Dosen::get();
         $data_user = User::get();
        return view ('admin/tambah_pengguna', compact('data_dosen', 'data_user'));
    }
    public function proses_input_pengguna(Request $request){
        User::create([
            'id' => $request->id,
            'nama' => $request->nama,
            'email' => $request->email,
            'email_verified_at'=> $request->created_at, 
            'password' => Hash::make($request->password),
            'remember_roken' => $request->remember_roken,
            'created_at' => $request->created_at,
            'updated_at' => $request->updated_at,

        ]);
        Session::flash('sukses','Data Berhasil Ditambahkan');
        return redirect ('lihat-data-pengguna');
    } 
    public function edit_data_pengguna($id){
        $data_user = User::where('id', $id)->first();
        $data_dosen = Dosen::get();
        Session::flash('sukses','Data Berhasil Di Update');
        return view ('admin/edit_pengguna', compact('data_dosen', 'data_user'));
    }
    public function proses_edit_pengguna(Request $request){
        $data_user = User::where('id', $request->id)->first();
        $data_user->nama = $request->nama;
        $data_user->email = $request->email;
        $data_user->save();
        Session::flash('sukses','Data Berhasil Di Update');
        return redirect ('lihat-data-pengguna');
    }
    public function hapus_data_pengguna($id){
        $data_user = User::find($id);
        $data_user -> delete();
        Session::flash('gagal','Data Berhasil Hapus');
        return redirect ('lihat-data-pengguna');
    }
    //Dosen 
    public function lihat_dosen(){
 	  	$data_dosen = Dosen::get();
    	return view ('admin/data_dosen', compact('data_dosen'));
    }
    public function tambah_dosen(){
    	return view ('admin/tambah_dosen');
    }
    public function proses_input_dosen(Request $request){
    	Dosen::create([
    		'id' => $request->nip,
    		'nip' => $request->nip,
            'prodi' => $request->prodi,
	    	'created_at' => $request->created_at,
	    	'updated_at' => $request->updated_at,

    	]);
        Session::flash('sukses','Data Berhasil Ditambahkan');
    	return redirect ('lihat-data-dosen');
    } 
    public function hapus_data_dosen($id){
    	$data_dosen = Dosen::find($id);
    	$data_dosen -> delete();
        Session::flash('gagal','Data Berhasil Hapus');
    	return redirect ('lihat-data-dosen');
    }
    public function edit_data_dosen($id){
    	$data_dosen = Dosen::where('id', $id)->first();
    	return view ('admin/edit_dosen', compact('data_dosen'));
    }
    public function proses_edit_dosen(Request $request){
    	$data_dosen = Dosen::where('id', $request->id)->first();
    	$data_dosen->nip = $request->nip;
        $data_dosen->prodi = $request->prodi;
	    $data_dosen->save();
        Session::flash('sukses','Data Berhasil Di Update');
    	return redirect ('lihat-data-dosen');
    }
    
}
