<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'nidn';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'nidn',
        'nama_dosen',
        'email',
    ];

    public function matakuliah()
    {
        return $this->hasMany(Matakuliah::class, 'nidn', 'nidn');
    }
}