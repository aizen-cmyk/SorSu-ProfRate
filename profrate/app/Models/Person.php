<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $fillable = [
        'category',
        'group_label',
        'name',
        'department_or_role',
        'image_path',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
