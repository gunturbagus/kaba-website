<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BusinessGallery extends Model
{
    protected $table = 'business_gallery';

    protected $fillable = ['foto_url', 'caption', 'urutan'];

    public function url(): string
    {
        return Storage::disk('public')->url($this->foto_url);
    }
}
