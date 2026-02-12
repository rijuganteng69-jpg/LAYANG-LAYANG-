<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'school',
        'phone',
        'email',
        'category_id',
    ];

    // Relasi: peserta milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
