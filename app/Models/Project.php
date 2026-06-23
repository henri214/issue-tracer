<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'deadline',
        'created_at',
        'updated_at'
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }
}
