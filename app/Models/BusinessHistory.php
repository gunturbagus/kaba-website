<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHistory extends Model
{
    protected $table = 'business_history';

    protected $fillable = ['tahun', 'judul', 'deskripsi', 'foto_url', 'urutan'];
}
