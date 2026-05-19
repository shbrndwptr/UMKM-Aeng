<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'title',
        'short_description',
        'content',
        'thumbnail',
        'post_date',
        'status',
    ];

    protected $appends = ['author', 'date', 'image'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAuthorAttribute()
    {
        return $this->user()->first()->name;
    }

    public function getDateAttribute()
    {
        return dateFormatter($this->post_date);
    }

    public function getImageAttribute()
    {
        return asset('storage/' . $this->thumbnail);
    }
}
