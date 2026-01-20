<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seans extends Model
{
    protected $table = 'seansy';  // Было: seans
    protected $fillable = ['id_klienta', 'id_kosmetologa', 'data_nachala', 'data_okonchaniya'];

    public function klient()
    {
        return $this->belongsTo(Klient::class, 'id_klienta');
    }

    public function kosmetolog()
    {
        return $this->belongsTo(Kosmetolog::class, 'id_kosmetologa');
    }

    public function okazannyeUslugi()
    {
        return $this->hasMany(OkazannayaUsluga::class, 'id_seansa');
    }
}
