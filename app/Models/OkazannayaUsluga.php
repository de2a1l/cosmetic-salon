<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OkazannayaUsluga extends Model
{
    protected $table = 'okazannaya_uslugi';  // Было: okazannaya_uslugas_table
    protected $fillable = ['id_seansa', 'id_uslugi'];

    public function seans()
    {
        return $this->belongsTo(Seans::class, 'id_seansa');
    }

    public function usluga()
    {
        return $this->belongsTo(Usluga::class, 'id_uslugi');
    }
}
