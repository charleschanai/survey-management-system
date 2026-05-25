<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'surveyer_id',
        'category_id',
        'title',
        'description',
        'status',
        'published_at',
        'closed_at',
        'public_uuid',
        'allow_anonymous',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'closed_at' => 'datetime',
        'allow_anonymous' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($survey) {
            if (!$survey->public_uuid) {
                $survey->public_uuid = Str::uuid();
            }
        });
    }

    public function surveyer()
    {
        return $this->belongsTo(User::class, 'surveyer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    public function isPublished()
    {
        return $this->status === 'published';
    }

    public function isClosed()
    {
        return $this->status === 'closed';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getPublicUrlAttribute()
    {
        return url('/public/surveys/' . $this->public_uuid);
    }
}
