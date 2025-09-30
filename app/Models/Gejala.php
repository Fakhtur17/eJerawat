<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    use HasFactory;

    protected $table = 'gejala';

    protected $fillable = [
        'nama',
        'kode',
    ];

    public function aturan()
    {
        return $this->hasMany(Aturan::class, 'gejala_id');
    }
}
