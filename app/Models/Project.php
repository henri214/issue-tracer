<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{

    use HasFactory;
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
