@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">{{ $post->exists ? 'Edit Blog' : 'Create Blog' }}</h1>
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card shadow-sm">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Location Name</label>
            <input class="form-control" name="location_name" value="{{ old('location_name', $post->location_name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Location (Barangay)</label>
            <select class="form-select" name="barangay" required>
                <option value="">Select barangay</option>
                @foreach($barangays as $b)<option value="{{ $b }}" @selected(old('barangay',$post->barangay)===$b)>{{ $b }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Category Main</label>
            <select class="form-select" id="category_main" name="category_main" required>
                <option value="">Select main category</option>
                @foreach($categories as $main => $subs)<option value="{{ $main }}" @selected(old('category_main',$post->category_main)===$main)>{{ $main }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Category Sub</label>
            <select class="form-select" id="category_sub" name="category_sub" required></select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Upload Image</label>
            <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $post->exists ? '' : 'required' }}>
        </div>
        <div class="col-12">
            <label class="form-label">Content</label>
            <textarea class="form-control" name="content" rows="8" required>{{ old('content', $post->content) }}</textarea>
        </div>
    </div>
    <div class="card-footer bg-white">
        <button class="btn btn-primary">{{ $post->exists ? 'Update' : 'Publish' }}</button>
    </div>
</form>
@endsection

@push('styles')
<style>
    .rating-stars {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: .25rem;
        font-size: 2rem;
        line-height: 1;
    }
    .rating-stars input {
        position: absolute;
        opacity: 0;
    }
    .rating-stars label {
        cursor: pointer;
        color: #d0d5dd;
        transition: transform .15s ease, color .15s ease;
    }
    .rating-stars label:hover,
    .rating-stars label:hover ~ label {
        color: #f59e0b;
        transform: scale(1.05);
    }
    .rating-stars input:checked ~ label {
        color: #f59e0b;
    }
</style>
@endpush

@push('scripts')
<script>
const categories = @json($categories);
const mainSel = document.getElementById('category_main');
const subSel = document.getElementById('category_sub');
const selectedSub = @json(old('category_sub', $post->category_sub));
function fillSub() {
    const subs = categories[mainSel.value] || [];
    subSel.innerHTML = '<option value="">Select sub category</option>';
    subs.forEach(s => {
        const o = document.createElement('option');
        o.value = s;
        o.textContent = s;
        if (s === selectedSub) o.selected = true;
        subSel.appendChild(o);
    });
}
mainSel.addEventListener('change', fillSub);
fillSub();
</script>
@endpush

