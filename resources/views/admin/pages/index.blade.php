@extends('admin.layouts.app')

@section('title', 'Pages')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pages</h1>
            <p class="text-muted mb-0 small">Manage static pages on your website.</p>
        </div>
        @can('pages.create')
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> New Page
            </a>
        @endcan
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Title or slug..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="published" @selected(request('status') === 'published')>Published</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary" title="Clear filters">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Title (EN)</th>
                        <th>Slug</th>
                        <th>Template</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $page)
                        @php $en = $page->translations->firstWhere('language_code', 'en'); @endphp
                        <tr>
                            <td>
                                <strong>{{ $en?->title ?? '—' }}</strong>
                                @if($page->is_homepage)
                                    <span class="badge bg-warning text-dark ms-1">Homepage</span>
                                @endif
                            </td>
                            <td><code class="small">{{ $en?->slug ?? '—' }}</code></td>
                            <td><span class="badge bg-light text-dark">{{ $page->template }}</span></td>
                            <td>
                                @if($page->workflow_status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($page->workflow_status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @else
                                    <span class="badge bg-info">{{ $page->workflow_status }}</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $page->updated_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    @can('pages.edit')
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('pages.delete')
                                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}"
                                              onsubmit="return confirm('Delete page {{ $en?->title }}? This cannot be undone.');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                No pages found.
                                @can('pages.create')
                                    <a href="{{ route('admin.pages.create') }}" class="d-block mt-2">
                                        Create the first page
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($pages->hasPages())
        <div class="mt-3 d-flex justify-content-center">
            {{ $pages->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection