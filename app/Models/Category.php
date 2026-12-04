<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'description', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Only categories the admin has kept on, in the order they should appear.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * How many creators have picked this category as their craft.
     */
    public function creatorCount(): int
    {
        return User::where('role', 'creator')
            ->where('is_active', true)
            ->where('craft', $this->slug)
            ->count();
    }
}
