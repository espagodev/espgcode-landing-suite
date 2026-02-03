<?php

namespace Espgcode\LandingSuite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Slider extends Model
{
    protected $table = 'sliders';

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = Str::slug($model->name);
            }
        });

        static::updating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class, 'slider_id')->orderBy('id');
    }

    public function isActive(): bool
    {
        return (string) $this->status === 'Active';
    }
}
