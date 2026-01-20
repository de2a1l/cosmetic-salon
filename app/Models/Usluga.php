<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usluga extends Model
{
    protected $table = 'uslugi';  // Было: uslugas_table
    protected $fillable = ['nazvanie', 'stoimost'];

    public function okazannyeUslugi()
    {
        return $this->hasMany(OkazannayaUsluga::class, 'id_uslugi');
    }
}
