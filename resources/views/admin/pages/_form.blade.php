@php
    $isEdit = isset($page);
    $action = $isEdit ? route('admin.pages.update', $page) : route('admin.pages.store');
    $method = $isEdit ? 'PUT' : 'POST';

    $en = $en ?? null;
    $sw = $sw ?? null;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if($isEdit) @method($method) @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="fas fa-language me-1"></i> Content</h6>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-en" type="button">
                                English
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-sw" type="button">
                                Kiswahili
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- English --}}
                        <div class="tab-pane fade show active" id="tab-en">
                            <div class="mb-3">
                                <label class="form-label">Title (EN) <span class="text-danger">*</span></label>
                                <input type="text" name="title[en]" class="form-control @error('title.en') is-invalid @enderror"
                                       value="{{ old('title.en', $en?->title) }}" required maxlength="255">
                                @error('title.en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Slug (EN)</label>
                                <input type="text" name="slug[en]" class="form-control @error('slug.en') is-invalid @enderror"
                                       value="{{ old('slug.en', $en?->slug) }}" placeholder="auto-generated from title if empty" maxlength="255">
                                @error('slug.en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">URL: /en/pages/<em>slug</em></small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Excerpt (EN)</label>
                                <textarea name="excerpt[en]" rows="2" class="form-control @error('excerpt.en') is-invalid @enderror"
                                          maxlength="500">{{ old('excerpt.en', $en?->excerpt) }}</textarea>
                                @error('excerpt.en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Content (EN)</label>
                                <textarea name="content[en]" rows="10" class="form-control @error('content.en') is-invalid @enderror">{{ old('content.en', $en?->content) }}</textarea>
                                @error('content.en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Title (EN)</label>
                                <input type="text" name="seo_title[en]" class="form-control"
                                       value="{{ old('seo_title.en', $en?->seo_title) }}" maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Description (EN)</label>
                                <textarea name="seo_description[en]" rows="2" class="form-control"
                                          maxlength="500">{{ old('seo_description.en', $en?->seo_description) }}</textarea>
                            </div>
                        </div>

                        {{-- Kiswahili --}}
                        <div class="tab-pane fade" id="tab-sw">
                            <div class="mb-3">
                                <label class="form-label">Title (SW) <span class="text-danger">*</span></label>
                                <input type="text" name="title[sw]" class="form-control @error('title.sw') is-invalid @enderror"
                                       value="{{ old('title.sw', $sw?->title) }}" required maxlength="255">
                                @error('title.sw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Slug (SW)</label>
                                <input type="text" name="slug[sw]" class="form-control @error('slug.sw') is-invalid @enderror"
                                       value="{{ old('slug.sw', $sw?->slug) }}" placeholder="auto-generated from title if empty" maxlength="255">
                                @error('slug.sw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">URL: /sw/pages/<em>slug</em></small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Excerpt (SW)</label>
                                <textarea name="excerpt[sw]" rows="2" class="form-control @error('excerpt.sw') is-invalid @enderror"
                                          maxlength="500">{{ old('excerpt.sw', $sw?->excerpt) }}</textarea>
                                @error('excerpt.sw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Content (SW)</label>
                                <textarea name="content[sw]" rows="10" class="form-control @error('content.sw') is-invalid @enderror">{{ old('content.sw', $sw?->content) }}</textarea>
                                @error('content.sw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Title (SW)</label>
                                <input type="text" name="seo_title[sw]" class="form-control"
                                       value="{{ old('seo_title.sw', $sw?->seo_title) }}" maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SEO Description (SW)</label>
                                <textarea name="seo_description[sw]" rows="2" class="form-control"
                                          maxlength="500">{{ old('seo_description.sw', $sw?->seo_description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="fas fa-cogs me-1"></i> Settings</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Template</label>
                        <select name="template" class="form-select" required>
                            @foreach(['default', 'about', 'contact', 'hse', 'quality'] as $tmpl)
                                <option value="{{ $tmpl }}"
                                    @selected(old('template', $page->template ?? 'default') === $tmpl)>
                                    {{ ucfirst($tmpl) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="workflow_status" class="form-select" required>
                            <option value="draft" @selected(old('workflow_status', $page->workflow_status ?? 'draft') === 'draft')>
                                Draft (hidden from public)
                            </option>
                            <option value="published" @selected(old('workflow_status', $page->workflow_status ?? 'draft') === 'published')>
                                Published (live on website)
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control"
                               value="{{ old('display_order', $page->display_order ?? 0) }}" min="0">
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_homepage" id="is_homepage" class="form-check-input" value="1"
                               @checked(old('is_homepage', $page->is_homepage ?? false))>
                        <label for="is_homepage" class="form-check-label">Set as homepage</label>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                               @checked(old('is_active', $page->is_active ?? true))>
                        <label for="is_active" class="form-check-label">Active</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Update Page' : 'Create Page' }}
                        </button>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>