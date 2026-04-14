<?php

        namespace App\Models;

        use Illuminate\Database\Eloquent\Factories\HasFactory;
        use Illuminate\Database\Eloquent\Model;

        class ProductCategory extends Model
        {
            use HasFactory;

            protected $fillable = [
                'name',
                'slug',
                'source',
                'description',
                'parent_id',
                'is_active'
            ];

            protected $casts = [
                'is_active' => 'boolean',
            ];

            public function products()
            {
                return $this->hasMany(Product::class, 'category_id');
            }

            public function parent()
            {
                return $this->belongsTo(ProductCategory::class, 'parent_id');
            }

            public function children()
            {
                return $this->hasMany(ProductCategory::class, 'parent_id');
            }

            public function scopeActive($query)
            {
                return $query->where('is_active', true);
            }

            public function scopeBySource($query, $source)
            {
                return $query->where('source', $source);
            }

            // Accessor for formatted name with source
            public function getFormattedNameAttribute()
            {
                return $this->source === 'tatua' ? '👕 ' . $this->name : '📖 ' . $this->name;
            }
        }
