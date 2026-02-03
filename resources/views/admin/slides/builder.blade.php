@extends($layout)

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">{{ __('Add Slide') }}</h4>
            <small class="text-muted">{{ __('Slider') }}: {{ $slider->name }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('landing-suite.sliders.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
    </div>

    @include('landing-suite::admin.partials.flash')

    <div class="card">
        <div class="card-body">

            <style>
                /* Match reference UI: yellow active item */
                #lsStepNav .list-group-item.active{
                    background:#f7c400;
                    border-color:#f7c400;
                    color:#111;
                }
                #lsStepNav .list-group-item{
                    border-radius:0;
                    border-left:0;
                    border-right:0;
                }
            </style>

            {{-- Slides selector --}}
            <div class="d-flex align-items-center gap-2 flex-wrap mb-4" style="min-height:44px;">
                <form method="POST" action="{{ route('landing-suite.slides.store', $slider) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary" style="width:56px;height:48px;">
                        <span class="fs-3">+</span>
                    </button>
                </form>

                @php $disk = config('landing-suite.uploads.disk', 'public'); @endphp
                @foreach($slides as $s)
                    @php
                        $url = $s->image_path ? \Illuminate\Support\Facades\Storage::disk($disk)->url($s->image_path) : null;
                        $active = $s->id === $slide->id;
                    @endphp
                    <a href="{{ route('landing-suite.sliders.builder', [$slider, 'slide_id' => $s->id]) }}"
                       class="d-inline-flex align-items-center justify-content-center text-decoration-none"
                       style="width:56px;height:48px;border-radius:10px;border:2px solid {{ $active ? '#111' : '#ddd' }};overflow:hidden;">
                        @if($url)
                            <img src="{{ $url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">{{ $s->id }}</div>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="list-group" id="lsStepNav">
                        <button type="button" class="list-group-item list-group-item-action active" data-step="image_button">{{ __('Image and Button') }}</button>
                        <button type="button" class="list-group-item list-group-item-action" data-step="title">{{ __('Title') }}</button>
                        <button type="button" class="list-group-item list-group-item-action" data-step="sub_title">{{ __('Sub Title') }}</button>
                        <button type="button" class="list-group-item list-group-item-action" data-step="description">{{ __('Description') }}</button>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <form method="POST" action="{{ route('landing-suite.slides.update', $slide) }}" enctype="multipart/form-data" id="lsSlideForm">
                        @csrf
                        @method('PUT')

                        <div class="ls-step" data-step="image_button">
                            @include('landing-suite::admin.slides.partials.step_image_button')
                        </div>

                        <div class="ls-step d-none" data-step="title">
                            @include('landing-suite::admin.slides.partials.step_title')
                        </div>

                        <div class="ls-step d-none" data-step="sub_title">
                            @include('landing-suite::admin.slides.partials.step_sub_title')
                        </div>

                        <div class="ls-step d-none" data-step="description">
                            @include('landing-suite::admin.slides.partials.step_description')
                        </div>

                        <div class="mt-4 d-flex justify-content-end gap-2" id="lsWizardButtons">
                            <button type="button" class="btn btn-outline-secondary" id="lsPrev">{{ __('Previous') }}</button>
                            <button type="button" class="btn btn-dark" id="lsNext">{{ __('Next') }}</button>
                            <a href="{{ route('landing-suite.sliders.builder', [$slider, 'slide_id' => $slide->id]) }}" class="btn btn-outline-secondary d-none" id="lsCancel">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-dark d-none" id="lsSave">{{ __('Save') }}</button>
                        </div>

                    </form>

                    <div class="mt-3">
                        <form method="POST" action="{{ route('landing-suite.slides.destroy', $slide) }}" onsubmit="return confirm('{{ __('Delete this slide?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">{{ __('Delete Slide') }}</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
(function(){
    const steps = ['image_button','title','sub_title','description'];
    let idx = 0;

    const stepEls = Array.from(document.querySelectorAll('.ls-step'));
    const navEls  = Array.from(document.querySelectorAll('#lsStepNav [data-step]'));
    const btnPrev = document.getElementById('lsPrev');
    const btnNext = document.getElementById('lsNext');
    const btnSave = document.getElementById('lsSave');
    const btnCancel = document.getElementById('lsCancel');

    function setStep(nextIdx){
        idx = Math.max(0, Math.min(steps.length-1, nextIdx));
        const key = steps[idx];

        stepEls.forEach(el => {
            el.classList.toggle('d-none', el.getAttribute('data-step') !== key);
        });

        navEls.forEach(el => {
            const active = el.getAttribute('data-step') === key;
            el.classList.toggle('active', active);
        });

        const isLast = idx === steps.length - 1;
        btnPrev.disabled = idx === 0;
        btnNext.classList.toggle('d-none', isLast);
        btnCancel && btnCancel.classList.toggle('d-none', !isLast);
        btnSave.classList.toggle('d-none', !isLast);
    }

    navEls.forEach(el => {
        el.addEventListener('click', () => {
            const key = el.getAttribute('data-step');
            setStep(steps.indexOf(key));
        });
    });

    btnPrev.addEventListener('click', () => setStep(idx - 1));
    btnNext.addEventListener('click', () => setStep(idx + 1));

    // Color picker sync
    document.querySelectorAll('[data-color-sync]').forEach(wrapper => {
        const picker = wrapper.querySelector('input[type="color"]');
        const text = wrapper.querySelector('input[type="text"]');
        if(!picker || !text) return;

        picker.addEventListener('input', () => text.value = picker.value);
        text.addEventListener('input', () => {
            if(/^#[0-9a-fA-F]{6}$/.test(text.value)) picker.value = text.value;
        });
    });

    setStep(0);
})();
</script>
@endpush
@endsection
