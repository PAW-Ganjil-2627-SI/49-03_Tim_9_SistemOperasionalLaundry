<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MesinCuci extends Model
{
    protected $table = 'mesincuci';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama_mc001',
        'kapasitas_kg',
    ];
}
