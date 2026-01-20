<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klient extends Model
{
    protected $table = 'klienty';  // Было: klients_table
    protected $fillable = ['fio'];

    public function seansy()
    {
        return $this->hasMany(Seans::class, 'id_klienta');
    }
}
