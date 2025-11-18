<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adverties extends Model
{
    /** @use HasFactory<\Database\Factories\AdvertiesFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
