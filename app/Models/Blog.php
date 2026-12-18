<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function categoryblog()
    {
        return $this->belongsTo('App\Models\CategoryBlog');
    }

    public function scopeSearch($query, $term)
    {
        $term = "%$term%";
        $query->where(function ($query) use ($term) {
            $query->where('judul', 'like', $term)
                ->orWhere('deskripsi', 'like', $term)
                ->orWhereHas('CategoryBlog', function ($query) use ($term) {
                    $query->where('category', 'like', $term);
                });
        });
    }
}
