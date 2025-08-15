@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Category</h3>
    <a href="{{ route('category.index') }}"></a>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('category.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input required type="text" name="name" id="name"
                               value="{{ old('name', $category->name) }}"
                               class="form-control" />
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input required type="text" name="slug" id="slug"
                               value="{{ old('slug', $category->slug) }}"
                               class="form-control" />
                        @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $category->description) }}</textarea>
                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary my-3">Update</button>
                        <a href="{{ route('category.index') }}" class="btn btn-danger my-3">Cancel</a>
                        <a href="{{ route('category.index') }}" class="btn btn-secondary my-3">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.getElementById('name')?.addEventListener('input', function () {
    const slugInput = document.getElementById('slug');
    if (slugInput && slugInput.value.trim() === '') {
        const value = this.value;
        const slug = value.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
        slugInput.value = slug;
    }
});
</script>
@endpush
