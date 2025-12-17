<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Artist extends Authenticatable
{
    use HasUuids;
    protected $fillable = [
        'google_id',
        'name',
        'email',
        'avatar',
        'password',
        'google_token',
        'google_refresh_token'
    ];

    public function tracks(){
        return $this->hasMany(Music::class);
    }
    
    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


}
