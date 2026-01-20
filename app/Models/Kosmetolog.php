<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kosmetolog extends Model
{
    protected $table = 'kosmetologs';

    protected $fillable = ['fio'];

    public function seansy()
    {
        return $this->hasMany(Seans::class, 'id_kosmetologa');
    }
}
