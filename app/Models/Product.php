<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'quote',
        'description',
        'price',
        'quality',
        'item_type',
        'charges',
        'item_key',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'quality' => 'integer',
            'charges' => 'integer',
        ];
    }
}
