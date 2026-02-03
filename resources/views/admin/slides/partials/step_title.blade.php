@php
    $dir = old('title_direction', $slide->title_direction);
@endphp

<div class="row g-3">
    <div class="col-12">
        <label class="form-label">{{ __('Title') }}</label>
        <input type="text" name="title_text" class="form-control" value="{{ old('title_text', $slide->title_text) }}" placeholder="{{ __('Title') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">{{ __('Text Size') }}</label>
        <input type="number" name="title_font_size" class="form-control" value="{{ old('title_font_size', $slide->title_font_size) }}" placeholder="44">
    </div>

    <div class="col-md-8">
        <label class="form-label">{{ __('Text Color') }}</label>
        <div class="input-group" data-color-sync>
            <span class="input-group-text p-1">
                <input type="color" value="{{ old('title_font_color', $slide->title_font_color ?? '#000000') }}" style="width:28px;height:28px;border:0;background:transparent;">
            </span>
            <input type="text" class="form-control" name="title_font_color" value="{{ old('title_font_color', $slide->title_font_color ?? '#000000') }}" placeholder="#000000">
        </div>
    </div>

    <div class="col-12">
        <label class="form-label d-block">{{ __('Alignment') }}</label>
        <div class="d-flex gap-4">
            @foreach(['Left','Center','Right'] as $p)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="title_direction" id="titleDir{{ $p }}" value="{{ $p }}" @checked($dir === $p)>
                    <label class="form-check-label" for="titleDir{{ $p }}">{{ __($p) }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Animation') }}</label>
        <select name="title_animation" class="form-select">
            <option value="">{{ __('None') }}</option>
            @foreach($animations as $a)
                <option value="{{ $a }}" @selected(old('title_animation', $slide->title_animation) === $a)>{{ $a }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Delay') }}</label>
        <div class="input-group">
            <span class="input-group-text">{{ __('Sec') }}</span>
            <input type="number" step="0.1" min="0" max="4" name="title_delay" class="form-control" value="{{ old('title_delay', $slide->title_delay) }}" placeholder="0.0 - 4.0">
        </div>
    </div>
</div>
