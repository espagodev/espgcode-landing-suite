<?php

namespace Espgcode\LandingSuite\Http\Controllers\Admin;

use Espgcode\LandingSuite\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SliderController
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

    public function index(Request $request): View
    {
        $this->check('sliders_view');

        $sliders = Slider::query()
            ->with(['slides' => function ($q) {
                $q->select(['id', 'slider_id', 'image_path'])->orderBy('id');
            }])
            ->orderByDesc('id')
            ->paginate(12);

        return view('landing-suite::admin.sliders.index', [
            'sliders' => $sliders,
            'layout' => config('landing-suite.layout', 'layouts.app'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->check('sliders_create');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'status' => ['nullable', 'in:Active,Inactive'],
        ]);

        $slider = Slider::create([
            'name' => $data['name'],
            'status' => $data['status'] ?? 'Active',
        ]);

        return redirect()
            ->route('landing-suite.sliders.index')
            ->with('success', __('Slider created.'));
    }

    public function edit(Slider $slider): View
    {
        $this->check('sliders_update');

        return view('landing-suite::admin.sliders.edit', [
            'slider' => $slider,
            'layout' => config('landing-suite.layout', 'layouts.app'),
        ]);
    }

    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $this->check('sliders_update');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'slug' => ['nullable', 'string', 'max:191'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);

        $slider->update($data);

        return redirect()
            ->route('landing-suite.sliders.index')
            ->with('success', __('Slider updated.'));
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $this->check('sliders_delete');

        $slider->delete();

        return redirect()
            ->route('landing-suite.sliders.index')
            ->with('success', __('Slider deleted.'));
    }
}
