<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_available',
        'badge'
    ];

    protected $casts = [
        'price' => 'float',
        'is_available' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function optionsRelation(): HasMany
    {
        return $this->hasMany(ProductOption::class);
    }

    public function getAvailableAttribute(): bool
    {
        return $this->is_available;
    }

    public function getCategorySlugAttribute(): ?string
    {
        return $this->category ? $this->category->slug : null;
    }

    public function getSubcategorySlugAttribute(): ?string
    {
        return $this->subcategory ? $this->subcategory->slug : null;
    }

    /**
     * Group options by type for Blade view
     */
    public function getOptionsAttribute(): array
    {
        $grouped = [];
        $options = $this->optionsRelation()->get();
        foreach ($options as $opt) {
            $label = $opt->option_name;
            if ($opt->extra_price > 0) {
                $label .= ' (+Rp ' . number_format($opt->extra_price, 0, ',', '.') . ')';
            }
            $grouped[$opt->option_type][] = $label;
        }
        return $grouped;
    }

    /**
     * Search products in MySQL
     */
    public static function search(string $keyword): Collection
    {
        return self::where('is_available', true)
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->with(['category', 'subcategory'])
            ->get();
    }

    /**
     * Filter products by category and subcategory in MySQL
     */
    public static function getByCategory(string $categorySlugOrName, ?string $subcategorySlug = null): Collection
    {
        $query = self::where('is_available', true)->with(['category', 'subcategory']);

        if (!empty($categorySlugOrName)) {
            $query->whereHas('category', function ($q) use ($categorySlugOrName) {
                $q->where('slug', strtolower($categorySlugOrName))
                  ->orWhere('name', strtoupper($categorySlugOrName));
            });
        }

        if (!empty($subcategorySlug)) {
            $query->whereHas('subcategory', function ($q) use ($subcategorySlug) {
                $q->where('slug', strtolower($subcategorySlug))
                  ->orWhere('name', $subcategorySlug);
            });
        }

        return $query->get();
    }
}
