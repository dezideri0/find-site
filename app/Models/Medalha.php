<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medalha extends Model
{
    protected $guarded = [];

public function ponto()    // a medalha pertence a um ponto
{
    return $this->belongsTo(Ponto::class);
}

public function users()    // muitos jogadores podem ter a mesma medalha
{
    return $this->belongsToMany(User::class)->withTimestamps();
}
}
