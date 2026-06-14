<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'gender',
        'phone',
        'address',
        'avatar',
        'birthday',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function avatarUrl(): string
    {
        if (! $this->avatar) {
            return 'https://via.placeholder.com/200x200?text=Avatar';
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        if (Str::startsWith($this->avatar, '/')) {
            return asset(ltrim($this->avatar, '/'));
        }

        return Storage::disk('public')->url($this->avatar);
    }
}
