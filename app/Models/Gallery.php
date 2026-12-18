<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function categorygallery()
    {
        return $this->belongsTo('App\Models\CategoryGallery');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('foto', 'like', $term)
                ->orWhereHas('categorygallery', function ($query) use ($term) {
                    $query->where('category', 'like', $term);
                });
        });
    }
}
