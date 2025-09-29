<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// default endpoint API: http://api-5sia1.test/api

//product Controller
//menampung semua logika dan perintah yang diarhkan
//dari endpoint url disini (api.php).
use App\Http\Controllers\ProductController;

/**
 * API Resource untuk model product
 */
//1. ambil semua data produk beserta
//action url = [namacontroller:: class, 'method']
Route::get('/products/semuanya', [ProductController::class, 'index']);
//2. cari produk tersedia berdasarkan nama
Route::get('/products/cari',[ProductController::class,'search']);

//Tugas CRUD Marsanda Salsabila Ramadani
//3. CREATE (buat / tambah produk baru)
Route::post('/products/buat',[productController::class,'store']);
//4.READ (ambil produk berdasarkan id)
Route::get('/products/item/{id}',[productController::class,'show']);
//5. UPDATE (update produk berdasarkan id)
Route::put('/products/update/{id}',[productController::class,'update']);
//6. DELETE (hapus produk berdasarkan id)
Route::delete('/products/hapus/{id}',[productController::class,'destroy']);

// route ambil semua data user
Route::get('/users', function () {
    //panggil semua data user dan simpan dalam variabel 4users
    //method with() digunakan untuk mengikutsertakan relasi
    //relasi yang disebutkan sesuai dengan nama method pada model
    $users = User::query()->with('products')->get();
    //convert ke dalam format json
    $json_users = json_encode($users);
    //berikan data json ke dalam
    return response()->json($users);
});

// route cari user berdasarkan id
//method get
Route::get('/users/find', function (Request $request) {
    //$user = User::find($request->id);
    //cari user dengan relasi
    $user = User:: query()
                ->where('id', $request->id)
                ->with('products')
                ->get();
    //dd($user);//dump and die
    return response()->json($user);
});

// route cari user berdasarkan kemiripan nama atau email
Route::get('/users/search', function (Request $request) {
    $users = User::where('name', 'like', '%'.$request->nama.'%')
        ->orWhere('email', 'like', '%'.$request->nama.'%')
        ->get();
    return response()->json($users);
});

// route registrasi user
Route::post('/register', function (Request $r) {
    
    try {
        //
        $validated = $r->validate([
            'nama' => 'required|max:255',
            'surel' => 'required|email|unique:users,email',
            'telp' => 'required|unique:users,phone',
            'sandi' => 'required|min:6'
        ]);

        $new_user = User::create([
            //field => params
            'name' => $r->nama,
            'email' => $r->surel,
            'phone' => $r->telp,
            'password' => Hash::make($r->sandi),
        ]);

         //return data user
        return response()->json($new_user);
    } catch (ValidationException $e) {
        return response()->json([
            'errors' => $e->validator->errors()
        ], );
    }
});

//ubah data user
//parameter nama,surel,telp,sandi
//method 'PUT' atau 'PATCH'
//data user yang akan diubah dicari 

Route::put('/user/edit/{user}',function (Request $r, User $user){
    try{
   $validated = $r->validate([
        'nama' => 'max:255',
        'surel' => 'email|unique:users,email,'.$user->id,
        'telp' => 'unique:users,phone,'.$user->id,
        'sandi' => 'min:6'
     ]);

     

     //----------cara yang komplek-----------
     //salin data yang diterima ke variabel baru
     $data = $r->all();
     //persiapan jika ada password yang diubah
     if (array_key_exists('sandi', $data)){
        //replace isi 'sandi' dengan hasil hash 'sandi'
        $data ['sandi'] = Hash::make($data['sandi']);
     }
     //ubah data user
     $user->update([
        'name' => $data['nama'] ?? $user->name,
        'email' => $data['surel'] ?? $user->email,
        'phone'=> $data['telp'] ?? $user->phone,
        'password'=> $data['sandi']?? $user->password,
     ]);
     //kembalikan data user yang sudah diubah beserta pesan sukses
     return response()->json([
        'pesan'=> 'sukses diubah!', 'user'=> $user
     ]);

    }catch(ValidationException $e){
        return $e->validator->errors();
    }
});


// hapus data user
     // method 'DELETE'
     // request dilakukan dengna menyertakan id user yang akan di hapus
     Route::delete('/user/delete', function (Request $r)
     {
        //temukan user berdasarkan id yang dikirim
        $user = User::find($r->id);
        //respon jika user tidak ditemukan
        if (! $user)
            return response()->json([
               'pesan' => 'Gagal! user tidak ditemukan.'
            ]);
        //hapus data user jika ada
        $user->delete();
        return response()->json([
            'pesan'=>'sukses!, pesan berhasil dihapus.'
        ]);
     });