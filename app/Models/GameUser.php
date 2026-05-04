<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid',
        'username',
        'avatar_url',
        'total_donated',
    ];

    protected $casts = [
        'total_donated' => 'decimal:2',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class, 'uid', 'uid');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->username ?? 'Player ' . $this->uid;
    }

    public function getAvatarAttribute(): string
    {
        return $this->avatar_url
            ?? 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&background=7c3aed&color=fff&size=128';
    }
}
