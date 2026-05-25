<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ResponseFeedback extends Model
{
    use HasFactory;

    protected $table = 'response_feedback';

    protected $fillable = [
        'response_id',
        'surveyer_id',
        'feedback',
    ];

    public function response()
    {
        return $this->belongsTo(Response::class);
    }

    public function surveyer()
    {
        return $this->belongsTo(User::class, 'surveyer_id');
    }
}