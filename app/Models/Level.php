<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $table = 'level';
    protected $primaryKey = 'id_level';

    protected $fillable = [
        'nama_level',
    ];

    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class, 'id_level', 'id_level');
    }
}
