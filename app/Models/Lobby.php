<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lobby extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'name',
        'code',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($lobby) {
            $lobby->code = self::generateUniqueCode();
        });
    }

    public static function generateUniqueCode()
    {
        do {
            $code = str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (self::where('code', $code)->exists());
        return $code;
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'lobby_user')->withTimestamps();
    }

    public function rounds()
    {
        return $this->hasMany(\App\Models\Round::class);
    }

    public function users()
    {
        return $this->hasMany(\App\Models\User::class, 'lobby_id');
    }
}
