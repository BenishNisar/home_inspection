@extends("Layout.layouttwo")
@section("AdminContent")

<style>
  /* Page Header */
  .page-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 20px 0;
  }
  .page-head h1 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .meta {
    font-size: 14px;
    color: #6b7280;
  }
  .toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .search-field {
    height: 38px;
    border: 1px solid #e5e7eb;
    border-radius: 999px;
    padding: 0 14px;
    min-width: 260px;
    outline: none;
    transition: border-color 0.3s;
  }
  .search-field:focus {
    border-color: #1d3a7d;
  }

  .btn-primary {
    background: #1d3a7d;
    border: none;
    color: #fff;
    border-radius: 999px;
    padding: 9px 20px;
    font-weight: 600;
    transition: background 0.3s;
  }
  .btn-primary:hover {
    background: #fc9928;
  }

  /* Table Wrapper */
  .table-wrapper {
    margin-top: 20px;
  }
  .table-responsive {
    border: 1px solid #eef0f3;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    background: #fff;
  }
  table.table {
    margin: 0;
    width: 100%;
    border-collapse: collapse;
  }
  thead th {
    background: #f8fafc;
    border-bottom: 1px solid #eef0f3;
    color: #111827;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 12px;
  }
  tbody td {
    vertical-align: middle;
    font-size: 14px;
    color: black !important  }

  /* Row Hover */
  tbody tr:hover {
    background: #f9fafb;
    transition: background 0.3s;
  }

  .user-cell {
    display: flex;
    flex-direction: column;
  }
  .user-name {
    font-weight: 600;
    color: #111827;
  }
  .user-sub {
    font-size: 12px;
    color: #6b7280;
  }

  /* Action Buttons */
  .actions {
    display: flex;
    justify-content: center;
    gap: 8px;
  }
  .actions i {
    color: #1d3a7d;
    cursor: pointer;
    font-size: 16px;
    transition: color 0.3s, transform 0.2s;
  }
  .actions i:hover {
    color: #fc9928;
    transform: scale(1.15);
  }

  .icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    background: #fff;
    color: #4b5563;
    transition: background 0.3s;
  }
  .icon-btn:hover {
    background: #f3f4f6;
  }

  /* Footer */
  .table tfoot td {
    border-top: 1px solid #eef0f3;
    background: #fafbfc;
  }

  @media (max-width: 768px) {
    .search-field {
      min-width: 150px;
    }
    .hide-sm {
      display: none;
    }
  }


  .btn, button {
    border-radius: var(--radius-sm) !important;
    /* padding
Shorthand property to set values for the thickness of the padding area. If left is omitted, it is the same as right. If bottom is omitted it is the same as top, if right is omitted it is the same as top. The value may not be negative.

Widely available across major browsers (Baseline since January 2018)
Learn more

Don't show
: 10px 20px !important; */
padding:0px !important;
    font-weight: 600 !important;
    font-size: 14px;
    transition: all 0.2s ease !important;
}

</style>

<div class="container-fluid">

  <!-- Header -->
  <div class="page-head">
    <div>
      <h1>
        <i class="fas fa-search"></i>
        SEO Settings
      </h1>
      <div class="meta">
        Total: {{ $seoSettings->count() }} {{ Str::plural('page', $seoSettings->count()) }}
      </div>
    </div>

    <div class="toolbar">
      <a href="{{ route('Dashboard.admin.seo-settings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Page
      </a>
      {{-- <a href="{{ route('Dashboard.admin.seo-settings.edit', 1) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit All Settings
      </a> --}}


    </div>
  </div>

  <!-- Table -->
  <div class="table-wrapper">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Page / Section</th>
            <th>Meta Title</th>
            <th>Meta Description</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>

        <tbody>
          @forelse($seoSettings as $i => $item)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>
                <div class="user-cell">
                  <div class="user-name">{{ $item->page_name }} @if($item->section_name) / {{ $item->section_name }} @endif</div>
                  <div class="user-sub">{{ $item->page_slug }}</div>
                </div>
              </td>
              <td>{{ Str::limit($item->meta_title, 60) }}</td>
              <td>{{ Str::limit($item->meta_description, 100) }}</td>
              <td class="text-center">
                <div class="actions">
                  <a class="icon-btn" href="{{ route('Dashboard.admin.seo-settings.edit', $item->id) }}" title="Edit">
                    <i class="fas fa-edit"></i>
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5">
                <div class="text-center py-4">
                  <div class="fw-semibold">No SEO pages found</div>
                  <small class="text-muted">Add new pages to manage SEO metadata.</small>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>

        @if($seoSettings->hasPages())
          <tfoot>
            <tr>
              <td colspan="5" class="p-2">
                <div class="d-flex justify-content-end">
                  {{ $seoSettings->links() }}
                </div>
              </td>
            </tr>
          </tfoot>
        @endif

      </table>
    </div>
  </div>

</div>

@endsection
