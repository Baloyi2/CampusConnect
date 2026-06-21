<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'module',
        'category',
        'title',
        'description',
        'status',
        'location',
        'contact_name',
        'contact_email',
        'starts_at',
        'ends_at',
        'price',
        'capacity',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'price' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
