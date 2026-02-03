@php
    $disk = config('landing-suite.uploads.disk', 'public');
    $imgUrl = $slide->image_path ? \Illuminate\Support\Facades\Storage::disk($disk)->url($slide->image_path) : null;
    $btnPos = old('button_position', $slide->button_position);
    $openYes = (old('is_open_in_new_window', $slide->is_open_in_new_window ?? 'Yes') === 'Yes');
@endphp

<div class="row g-3">
    <div class="col-12">
        <label class="form-label">{{ __('Image') }}</label>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="border rounded" style="width:120px;height:80px;overflow:hidden;background:#f8f9fa;">
                @if($imgUrl)
                    <img src="{{ $imgUrl }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">{{ __('No image') }}</div>
                @endif
            </div>

            <div class="flex-grow-1">
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">{{ __('Max 5MB. Recommended: 1600x700 (you can change later).') }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Button Title') }}</label>
        <input type="text" name="button_title" class="form-control" value="{{ old('button_title', $slide->button_title) }}" placeholder="{{ __('Button Title') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Button Link') }}</label>
        <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $slide->button_link) }}" placeholder="{{ __('Button Link') }}">
    </div>

    <div class="col-12">
        <label class="form-label d-block">{{ __('Button Alignment') }}</label>
        <div class="d-flex gap-4">
            @foreach(['Left','Center','Right'] as $p)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="button_position" id="btnPos{{ $p }}" value="{{ $p }}" @checked($btnPos === $p)>
                    <label class="form-check-label" for="btnPos{{ $p }}">{{ __($p) }}</label>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Button Text Color') }}</label>
        <div class="input-group" data-color-sync>
            <span class="input-group-text p-1">
                <input type="color" value="{{ old('button_font_color', $slide->button_font_color ?? '#ffffff') }}" style="width:28px;height:28px;border:0;background:transparent;">
            </span>
            <input type="text" class="form-control" name="button_font_color" value="{{ old('button_font_color', $slide->button_font_color ?? '#ffffff') }}" placeholder="#ffffff">
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Button Background Color') }}</label>
        <div class="input-group" data-color-sync>
            <span class="input-group-text p-1">
                <input type="color" value="{{ old('button_bg_color', $slide->button_bg_color ?? '#000000') }}" style="width:28px;height:28px;border:0;background:transparent;">
            </span>
            <input type="text" class="form-control" name="button_bg_color" value="{{ old('button_bg_color', $slide->button_bg_color ?? '#000000') }}" placeholder="#000000">
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Animation') }}</label>
        <select name="button_animation" class="form-select">
            @foreach($animations as $a)
                <option value="{{ $a }}" @selected(old('button_animation', $slide->button_animation ?? 'fadeIn') === $a)>{{ $a }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">{{ __('Delay') }}</label>
        <div class="input-group">
            <span class="input-group-text">{{ __('Sec') }}</span>
            <input type="number" step="0.1" min="0" max="4" name="button_delay" class="form-control" value="{{ old('button_delay', $slide->button_delay) }}" placeholder="0.0 - 4.0">
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">{{ __('Open In New Window') }}</label>
        <div class="form-check form-switch">
            <input type="hidden" name="is_open_in_new_window" value="No">
            <input class="form-check-input" type="checkbox" id="openNewWin" name="is_open_in_new_window" value="Yes" @checked($openYes)>
            <label class="form-check-label" for="openNewWin">{{ $openYes ? __('Yes') : __('No') }}</label>
        </div>
    </div>
</div>
