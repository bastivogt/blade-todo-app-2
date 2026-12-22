<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Todo extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'completed',
    ];

    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
        ];
    }


    public function shortDescription($limit = 50): string
    {
        if ($limit === false) {
            return $this->description;
        }
        return Str::limit($this->description, $limit);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
