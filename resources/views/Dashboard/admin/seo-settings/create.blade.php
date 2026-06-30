@extends("Layout.layouttwo")
@section("AdminContent")

<style>
    .form-control, .form-select {
        height: 38px;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-radius: 0;
        transition: border-color 0.3s ease-in-out;
        width: 100%;
    }

    .form-control:focus, .form-select:focus {
        border-color: #b10937;
        box-shadow: none;
    }

    .form-label{
        font-weight: 600;
    }

    input[readonly]::placeholder, select.form-select{
        font-weight: 300;
    }

    textarea.form-control {
        resize: none;
        height: auto;
    }

    .square-button {
        width: 80px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0;
        font-weight: 600;
    }

    .btn-primary {
        background: #1d3a7d;
        border: none;
        color: #fff;
        padding: 9px 16px;
    }

    .btn-primary:hover {
        background: #fc9928;
        color: #fff;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 20px;
    }
</style>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container mt-4">
    <h1 style="font-size: 23px; font-weight:bolder;">Add New SEO Page</h1><br>
    <form action="{{ route('Dashboard.admin.seo-settings.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="page_name" class="form-label">Page Name (Display Only)</label>
                <input type="text" name="page_name" class="form-control" placeholder="e.g. Services Page" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="page_slug" class="form-label">URL Slug</label>
                <input type="text" name="page_slug" class="form-control" placeholder="e.g. services" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label for="meta_title" class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control" placeholder="Enter SEO title" required>
            </div>

            <div class="col-md-12 mb-3">
                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                <input type="text" name="meta_keywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
            </div>

            <div class="col-md-12 mb-3">
                <label for="canonical_url" class="form-label">Canonical URL</label>
                <input type="text" name="canonical_url" class="form-control" placeholder="https://example.com/page">
            </div>

            <div class="col-md-12 mb-3">
                <label for="meta_description" class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="4" placeholder="Describe the page content..."></textarea>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">Index Page</label><br>
                <input type="checkbox" name="is_indexed" value="1" checked class="form-control" style="width:auto;">
            </div>
        </div>

        <div class="mb-3" style="display: flex; justify-content: flex-end; gap:10px;">
            <a href="{{ route('Dashboard.admin.seo-settings.index') }}" class="btn square-button" style="background-color:#6c757d;color:white;">Cancel</a>
            <button type="submit" class="btn square-button" style="background-color:#1d3a7d ;color:white;">Save</button>
        </div>

    </form>
</div>

@endsection
