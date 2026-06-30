@extends("Layout.layouttwo")
@section("AdminContent")

<div class="container mt-4">
    <h2>Edit SEO Settings</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('Dashboard.admin.seo-settings.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- SEO Page Details -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Page Name (Display Only)</label>
                <input type="text" name="page_name" class="form-control" value="{{ $item->page_name }}" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">URL Slug</label>
                <input type="text" name="page_slug" class="form-control" value="{{ $item->page_slug }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="{{ $item->meta_title }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Meta Keywords</label>
                <input type="text" name="meta_keywords" class="form-control" value="{{ $item->meta_keywords }}">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Canonical URL</label>
                <input type="url" name="canonical_url" class="form-control" value="{{ $item->canonical_url }}">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="4">{{ $item->meta_description }}</textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Index Page</label><br>
                <input type="checkbox" name="is_indexed" value="1" {{ $item->is_indexed ? 'checked' : '' }}>
            </div>
        </div>

        <!-- Submit and cancel Buttons -->
        <div class="mb-3 text-end">
            <a href="{{ route('Dashboard.admin.seo-settings.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn" style="background-color:#1d3a7d;color:white;">Update</button>
        </div>
    </form>
</div>

@endsection
