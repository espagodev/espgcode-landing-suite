<?php

namespace Espgcode\LandingSuite\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slide extends Model
{
    protected $table = 'slides';

    protected $fillable = [
        'slider_id',
        'image_path',
        'title_text',
        'title_animation',
        'title_delay',
        'title_font_color',
        'title_font_size',
        'title_direction',
        'sub_title_text',
        'sub_title_animation',
        'sub_title_delay',
        'sub_title_font_color',
        'sub_title_font_size',
        'sub_title_direction',
        'description_title_text',
        'description_title_animation',
        'description_title_delay',
        'description_title_font_color',
        'description_title_font_size',
        'description_title_direction',
        'button_title',
        'button_link',
        'button_font_color',
        'button_bg_color',
        'button_position',
        'button_animation',
        'button_delay',
        'is_open_in_new_window',
    ];

    protected $casts = [
        'title_delay' => 'float',
        'sub_title_delay' => 'float',
        'description_title_delay' => 'float',
        'button_delay' => 'float',
        'title_font_size' => 'integer',
        'sub_title_font_size' => 'integer',
        'description_title_font_size' => 'integer',
    ];

    public function slider(): BelongsTo
    {
        return $this->belongsTo(Slider::class, 'slider_id');
    }
}
