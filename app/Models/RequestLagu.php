<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestLagu extends Model
{
    protected $fillable = ['nama', 'lagu', 'pesan'];
}
