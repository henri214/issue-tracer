<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'color',
        'created_at',
        'updated_at'
    ];
    public function issues()
    {
        return $this->belongsToMany(Issue::class);
    }
}
