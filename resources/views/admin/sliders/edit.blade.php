@extends($layout)

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">{{ __('Edit Slider') }}</h4>
            <small class="text-muted">{{ $slider->name }}</small>
        </div>
        <div>
            <a href="{{ route('landing-suite.sliders.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
    </div>

    @include('landing-suite::admin.partials.flash')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('landing-suite.sliders.update', $slider) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $slider->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Slug') }}</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $slider->slug) }}" placeholder="home-page">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Status') }}</label>
                        <select name="status" class="form-select" required>
                            <option value="Active" @selected(old('status', $slider->status) === 'Active')>{{ __('Active') }}</option>
                            <option value="Inactive" @selected(old('status', $slider->status) === 'Inactive')>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('landing-suite.sliders.builder', $slider) }}" class="btn btn-outline-primary">{{ __('Open Builder') }}</a>
                    <button type="submit" class="btn btn-dark">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
