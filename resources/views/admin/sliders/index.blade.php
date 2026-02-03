@extends($layout)

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">{{ __('Sliders') }}</h4>
            <small class="text-muted">{{ __('Manage sliders and their slides.') }}</small>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lsAddSliderModal">
                + {{ __('Add Slider') }}
            </button>
        </div>
    </div>

    @include('landing-suite::admin.partials.flash')

    <div class="row g-3">
        @foreach($sliders as $slider)
            @php
                $slides = $slider->slides ?? collect();
                $first3 = $slides->take(3);
                $extra = max(0, $slides->count() - $first3->count());
                $isActive = (string) $slider->status === 'Active';
                $disk = config('landing-suite.uploads.disk', 'public');
            @endphp
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold fs-5">{{ $slider->name }}</div>
                                <div class="mt-1">
                                    <span class="badge {{ $isActive ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $isActive ? __('Active') : __('Inactive') }}
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('landing-suite.sliders.edit', $slider) }}" class="btn btn-outline-secondary btn-sm" title="{{ __('Edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('landing-suite.sliders.destroy', $slider) }}" onsubmit="return confirm('{{ __('Delete this slider?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mt-3 d-flex align-items-center gap-2 flex-wrap" style="min-height: 44px;">
                            <a href="{{ route('landing-suite.sliders.builder', $slider) }}" class="text-decoration-none d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;border:1px solid #ddd;border-radius:10px;">
                                <i class="bi bi-plus"></i>
                            </a>

                            @foreach($first3 as $s)
                                @php
                                    $url = $s->image_path ? \Illuminate\Support\Facades\Storage::disk($disk)->url($s->image_path) : null;
                                @endphp
                                <div class="rounded-circle overflow-hidden" style="width:36px;height:36px;border:1px solid #eee;">
                                    @if($url)
                                        <img src="{{ $url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="font-size:12px;">{{ __('No') }}</div>
                                    @endif
                                </div>
                            @endforeach

                            @if($extra > 0)
                                <span class="text-muted">+{{ $extra }}</span>
                            @endif
                        </div>

                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <a href="{{ route('landing-suite.sliders.builder', $slider) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-grid"></i> {{ __('Builder') }}
                            </a>
                            <a href="{{ route('landing-suite.sliders.edit', $slider) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-pencil"></i> {{ __('Edit') }}
                            </a>
                            <a href="#" class="btn btn-outline-secondary btn-sm disabled">
                                <i class="bi bi-eye"></i> {{ __('Preview') }}
                            </a>
                            <a href="#" class="btn btn-outline-secondary btn-sm disabled">
                                <i class="bi bi-box-arrow-up"></i> {{ __('Export') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $sliders->links() }}
    </div>

</div>

{{-- Modal: Add Slider --}}
<div class="modal fade" id="lsAddSliderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('landing-suite.sliders.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Add Slider') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="{{ __('Name') }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">{{ __('Status') }}</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="lsStatusSwitch" checked>
                            <label class="form-check-label" for="lsStatusSwitch">{{ __('Active') }}</label>
                        </div>
                        <input type="hidden" name="status" id="lsStatusValue" value="Active">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                    <button type="submit" class="btn btn-dark">{{ __('Create') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function(){
        const sw = document.getElementById('lsStatusSwitch');
        const v  = document.getElementById('lsStatusValue');
        if(sw && v){
            sw.addEventListener('change', function(){
                v.value = sw.checked ? 'Active' : 'Inactive';
            });
        }
    })();
</script>
@endpush
@endsection
