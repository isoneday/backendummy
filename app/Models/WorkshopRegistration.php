<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkshopRegistration extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'institution',
        'experience_level',
        'selected_topics',
        'notes',
        'agreed_to_terms',
        'registered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'selected_topics' => 'array',
            'agreed_to_terms' => 'boolean',
            'registered_at' => 'datetime',
        ];
    }
}
