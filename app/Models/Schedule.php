<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable=['cinema_id','movie_id','hours','price'];

     //dimigration support json, biar isi data jsonnya menggunakan format array, tambahkan :
    public function casts(): array {
	    return [
		    'hours' => 'array'
        ];
    }

     //karna cinema posisi one, jadi tunggal
    public function cinema() {
	//karna schedule diposisi dua, gunakan belongsTo untuk menyambungkannya
	    return $this->belongsTo(Cinema::class);
    }
    public function movie() {
	    return $this->belongsTo(Movie::class);
    }

     public function tickets() {
        return $this->hasMany(Ticket::class);
    }
}
