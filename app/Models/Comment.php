<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'issue_id',
        'author_name',
        'body',
        'created_at',
        'updated_at'
    ];
    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }
}
