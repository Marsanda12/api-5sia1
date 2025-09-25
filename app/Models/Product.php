<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;
    //izinkan semua kolom diisi secara masal (mass assigment)
    protected $guarded = [];

    //format data saat dipanggil
    protected $casts = [
        'is_available' => 'boolean',
    ];

    //sembunyikan kolom tertentu
    protected $hidden = ['image_path'];

    //sisipkan data baru pada objek produk
    protected $appends = ['image_url'];

    //format alamat gambar menjadi url
    public function imageUrl(): Attribute
    {
        return Attribute:: make(
            //ternary (short) if untuk memeriksa kolom image_path
            get: fn() => $this -> image_path
                        //return url foto 
                        ? storage::disk('public')
                          ->url($this->image_path)
                        //return null jka tidak ada
                        :null,
            
            //set : format data yang akan dsimpan ke dalam database
        );
    }

    //sambung relasi produk dengan user
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
