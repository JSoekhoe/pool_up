<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Round extends Model
{
    protected $fillable = ['lobby_id', 'entry_fee', 'status', 'winner_id'];

    public function lobby()
    {
        return $this->belongsTo(Lobby::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('accepted', 'voted', 'vote_for_id')
            ->withTimestamps();
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }
}
