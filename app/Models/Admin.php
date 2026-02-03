<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'password',
        'nama_admin',
        'id_level',
    ];

    protected $hidden = [
        'password',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class, 'id_level', 'id_level');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_user', 'id_user');
    }
}
