<?php

namespace Espgcode\LandingSuite\Http\Controllers\Admin;

use Espgcode\LandingSuite\Models\Slide;
use Espgcode\LandingSuite\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SlideController
{
    protected function check(string $permissionKey): void
    {
        if (!(bool) config('landing-suite.permissions_enabled', true)) {
            return;
        }

        $perm = config('landing-suite.permissions.' . $permissionKey);
        if ($perm && auth()->check()) {
            abort_unless(auth()->user()->can($perm), 403);
        }
    }

    public function builder(Request $request, Slider $slider): View
    {
        $this->check('slides_manage');

        $slides = $slider->slides()->get();

        if ($slides->isEmpty()) {
            $slides->push($slider->slides()->create($this->defaultSlideData()));
        }

        $activeSlideId = (int) $request->get('slide_id', 0);
        $activeSlide = $activeSlideId
            ? $slides->firstWhere('id', $activeSlideId)
            : $slides->first();

        // Fallback
        if (!$activeSlide) {
            $activeSlide = $slides->first();
        }

        return view('landing-suite::admin.slides.builder', [
            'layout' => config('landing-suite.layout', 'layouts.app'),
            'slider' => $slider,
            'slides' => $slides,
            'slide'  => $activeSlide,
            'animations' => $this->animations(),
            'directions' => ['Left', 'Center', 'Right'],
        ]);
    }

    public function store(Request $request, Slider $slider): RedirectResponse
    {
        $this->check('slides_manage');

        $slide = $slider->slides()->create($this->defaultSlideData());

        return redirect()
            ->route('landing-suite.sliders.builder', [$slider, 'slide_id' => $slide->id])
            ->with('success', __('Slide created.'))
            ->withFragment('slide-' . $slide->id);
    }

    public function update(Request $request, Slide $slide): RedirectResponse
    {
        $this->check('slides_manage');

        $data = $request->validate([
            'title_text' => ['nullable', 'string', 'max:191'],
            'title_font_size' => ['nullable', 'integer', 'min:1', 'max:200'],
            'title_font_color' => ['nullable', 'string', 'max:191'],
            'title_direction' => ['nullable', 'in:Left,Center,Right'],
            'title_animation' => ['nullable', 'string', 'max:191'],
            'title_delay' => ['nullable', 'numeric', 'min:0', 'max:4'],

            'sub_title_text' => ['nullable', 'string', 'max:191'],
            'sub_title_font_size' => ['nullable', 'integer', 'min:1', 'max:200'],
            'sub_title_font_color' => ['nullable', 'string', 'max:191'],
            'sub_title_direction' => ['nullable', 'in:Left,Center,Right'],
            'sub_title_animation' => ['nullable', 'string', 'max:191'],
            'sub_title_delay' => ['nullable', 'numeric', 'min:0', 'max:4'],

            'description_title_text' => ['nullable', 'string', 'max:191'],
            'description_title_font_size' => ['nullable', 'integer', 'min:1', 'max:200'],
            'description_title_font_color' => ['nullable', 'string', 'max:191'],
            'description_title_direction' => ['nullable', 'in:Left,Center,Right'],
            'description_title_animation' => ['nullable', 'string', 'max:191'],
            'description_title_delay' => ['nullable', 'numeric', 'min:0', 'max:4'],

            'button_title' => ['nullable', 'string', 'max:191'],
            'button_link' => ['nullable', 'string', 'max:191'],
            'button_font_color' => ['nullable', 'string', 'max:20'],
            'button_bg_color' => ['nullable', 'string', 'max:20'],
            'button_position' => ['nullable', 'in:Left,Center,Right'],
            'button_animation' => ['nullable', 'string', 'max:191'],
            'button_delay' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'is_open_in_new_window' => ['nullable', 'in:Yes,No'],

            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $disk = (string) config('landing-suite.uploads.disk', 'public');
            $dir  = (string) config('landing-suite.uploads.dir', 'landing/slides');

            $newPath = $request->file('image')->store($dir, $disk);

            // delete old
            if (!empty($slide->image_path)) {
                try {
                    Storage::disk($disk)->delete($slide->image_path);
                } catch (\Throwable $e) {
                    // ignore
                }
            }

            $data['image_path'] = $newPath;
        }

        $slide->update($data);

        return redirect()
            ->route('landing-suite.sliders.builder', [$slide->slider, 'slide_id' => $slide->id])
            ->with('success', __('Slide saved.'));
    }

    public function destroy(Slide $slide): RedirectResponse
    {
        $this->check('slides_manage');

        $slider = $slide->slider;

        // delete image file
        if (!empty($slide->image_path)) {
            $disk = (string) config('landing-suite.uploads.disk', 'public');
            try {
                Storage::disk($disk)->delete($slide->image_path);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        $slide->delete();

        return redirect()
            ->route('landing-suite.sliders.builder', $slider)
            ->with('success', __('Slide deleted.'));
    }

    protected function defaultSlideData(): array
    {
        return [
            'button_font_color' => '#ffffff',
            'button_bg_color' => '#000000',
            'button_animation' => 'fadeIn',
            'is_open_in_new_window' => 'Yes',
        ];
    }

    protected function animations(): array
    {
        return [
            'fadeIn',
            'fadeInUp',
            'fadeInDown',
            'fadeInLeft',
            'fadeInRight',
            'zoomIn',
            'slideInLeft',
            'slideInRight',
        ];
    }
}
