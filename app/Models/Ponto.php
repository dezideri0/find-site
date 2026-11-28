<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ponto extends Model
{
    protected $guarded = [];   // libera o preenchimento via create() (ok em projeto de faculdade)

public function medalha()  // 1 ponto tem 1 medalha
{
    return $this->hasOne(Medalha::class);
}
}
