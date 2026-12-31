<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\PageTranslation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $query = Page::with(['translations']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('workflow_status', $request->input('status'));
        }

        $pages = $query->orderBy('display_order')
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.create');
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $page = Page::create([
                'template' => $data['template'],
                'workflow_status' => $data['workflow_status'],
                'is_homepage' => $data['is_homepage'] ?? false,
                'display_order' => $data['display_order'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
                'published_at' => $data['workflow_status'] === 'published' ? now() : null,
            ]);

            foreach (['en', 'sw'] as $locale) {
                $slug = $this->resolveSlug($data['slug'][$locale] ?? null, $data['title'][$locale]);
                $this->assertSlugUnique($locale, $slug);

                $page->translations()->create([
                    'language_code' => $locale,
                    'title' => $data['title'][$locale],
                    'slug' => $slug,
                    'excerpt' => $data['excerpt'][$locale] ?? null,
                    'content' => $data['content'][$locale] ?? null,
                    'seo_title' => $data['seo_title'][$locale] ?? null,
                    'seo_description' => $data['seo_description'][$locale] ?? null,
                ]);
            }

            AuditLog::record('page_created', 'pages', $page);
        });

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        $page->load('translations');

        return view('admin.pages.edit', [
            'page' => $page,
            'en' => $page->translations->firstWhere('language_code', 'en'),
            'sw' => $page->translations->firstWhere('language_code', 'sw'),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $this->authorize('update', $page);
        $data = $request->validated();

        DB::transaction(function () use ($page, $data) {
            $page->update([
                'template' => $data['template'],
                'workflow_status' => $data['workflow_status'],
                'is_homepage' => $data['is_homepage'] ?? false,
                'display_order' => $data['display_order'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
                'updated_by' => auth()->id(),
                'published_at' => $data['workflow_status'] === 'published'
                    ? ($page->published_at ?? now())
                    : null,
            ]);

            foreach (['en', 'sw'] as $locale) {
                $slug = $this->resolveSlug($data['slug'][$locale] ?? null, $data['title'][$locale]);
                $this->assertSlugUnique($locale, $slug, $page->id);

                $page->translations()->updateOrCreate(
                    ['language_code' => $locale],
                    [
                        'title' => $data['title'][$locale],
                        'slug' => $slug,
                        'excerpt' => $data['excerpt'][$locale] ?? null,
                        'content' => $data['content'][$locale] ?? null,
                        'seo_title' => $data['seo_title'][$locale] ?? null,
                        'seo_description' => $data['seo_description'][$locale] ?? null,
                    ]
                );
            }

            AuditLog::record('page_updated', 'pages', $page);
        });

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        DB::transaction(function () use ($page) {
            AuditLog::record('page_deleted', 'pages', $page);
            $page->translations()->delete();
            $page->delete();
        });

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page deleted successfully.');
    }

    private function resolveSlug(?string $slug, string $title): string
    {
        if ($slug && trim($slug) !== '') {
            return Str::slug($slug);
        }
        return Str::slug($title);
    }

    private function assertSlugUnique(string $locale, string $slug, ?int $ignorePageId = null): void
    {
        $query = PageTranslation::where('language_code', $locale)
            ->where('slug', $slug);

        if ($ignorePageId) {
            $query->where('page_id', '!=', $ignorePageId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                "slug.{$locale}" => "The slug '{$slug}' is already taken for language {$locale}.",
            ]);
        }
    }
}