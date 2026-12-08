<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'category',
        'price_label',
        'unit_label',
        'valid_until',
        'facilities',
        'banner_path',
        'is_active',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function getBannerUrlAttribute(): string
    {
        if ($this->banner_path) {
            return asset('storage/' . $this->banner_path);
        }

        return asset('images/hero.jpg');
    }

    public function getFacilityListAttribute(): array
    {
        if (!$this->facilities) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($line) => trim($line),
            preg_split("/\r\n|\n|\r/", $this->facilities)
        )));
    }
}
