<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = env('API_BASE_URL', 'https://akbulut.com.tm/api');
    }

    private function apiGet(string $endpoint, array $params = []): ?array
    {
        try {
            $response = Http::withOptions(['verify' => false, 'timeout' => 8, 'connect_timeout' => 5])
                ->get("{$this->apiBaseUrl}/{$endpoint}", $params);
            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            \Log::warning("API request failed [{$endpoint}]: " . $e->getMessage());
            return null;
        }
    }

    public function index()
    {
        // Fetch categories from API
        $categoriesJson = $this->apiGet('categories');
        $apiCategories  = collect($categoriesJson['data'] ?? []);

        // Enrich with slugs from DB (graceful fallback if DB unavailable)
        try {
            $dbSlugs = Category::whereIn('id', $apiCategories->pluck('id')->toArray())->pluck('slug', 'id');
        } catch (\Exception $e) {
            $dbSlugs = collect();
        }
        $categories = $apiCategories->map(function ($cat) use ($dbSlugs) {
            $cat = is_array($cat) ? (object)$cat : $cat;
            $cat->slug = $dbSlugs[$cat->id] ?? null;
            // Use local cached WebP image if available, otherwise keep API URL
            $localImg = public_path("images/categories/cat_{$cat->id}.webp");
            if (file_exists($localImg)) {
                $cat->image = asset("images/categories/cat_{$cat->id}.webp");
            }
            return $cat;
        });

        // Fetch latest news from API
        $newsJson = $this->apiGet('latest_news');
        $newsData = $newsJson['data'] ?? [];

        // Fetch sliders from API
        $slidersJson = $this->apiGet('home_sliders_web');
        $sliders     = collect($slidersJson['data'] ?? []);

        // Convert to paginated collection
        $perPage = env('perPage', 10);
        $news = new LengthAwarePaginator(
            collect($newsData)->take($perPage),
            count($newsData),
            $perPage,
            1
        );

        return view('site.welcome', compact('categories', 'news', 'sliders'));
    }

    public function aboutUs()
    {
        $locale  = app()->getLocale();
        $json    = $this->apiGet('about_us', ['lang' => $locale]);
        $aboutUs = $json ? (object)($json['data'] ?? []) : null;

        return view('site.about.about_us', compact('aboutUs'));
    }

    public function allNews()
    {
        $page    = request('page', 1);
        $perPage = env('perPage', 10);
        $locale  = app()->getLocale();

        $json     = $this->apiGet('news', ['page' => $page, 'per_page' => $perPage, 'lang' => $locale]);
        $newsData = $json['data'] ?? [];

        $news = new LengthAwarePaginator(
            collect($newsData),
            count($newsData),
            $perPage,
            $page,
            ['path' => request()->url()]
        );

        return view('site.news', compact('news'));
    }

    public function showNews($newsId)
    {
        // If numeric ID only, redirect to SEO-friendly {id}-{slug} URL
        if (is_numeric($newsId)) {
            $locale = app()->getLocale();
            $json   = $this->apiGet("news/{$newsId}", ['lang' => $locale]);
            if ($json) {
                $newsData = (object)($json['data'] ?? []);
                $title    = $newsData->title ?? '';
                $slug     = \Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit($title, 60, ''));
                if ($slug) {
                    return redirect()->route('web.news.slug', ['id' => $newsId, 'slug' => $slug], 301);
                }
            }
        }
        return $this->renderNewsDetail($newsId);
    }

    public function showNewsBySlug(int $id, string $slug)
    {
        return $this->renderNewsDetail($id);
    }

    private function renderNewsDetail($newsId)
    {
        $locale = app()->getLocale();

        $json    = $this->apiGet("news/{$newsId}", ['lang' => $locale]);
        $news    = $json ? (object)($json['data'] ?? []) : null;

        $topJson  = $this->apiGet('news', ['lang' => $locale]);
        $allNews  = collect($topJson['data'] ?? []);
        $top_news = $allNews->where('id', '!=', $newsId)->random(min(6, $allNews->count()));

        return view('site.newsdetail', compact('news', 'top_news'));
    }

    public function categoryProducts(Request $request)
    {
        $category_id = $request->get('category_id');

        // Redirect old ?category_id=N URLs to the SEO-friendly slug URL
        if ($category_id) {
            try {
                $category = Category::find($category_id);
                if ($category && $category->slug) {
                    return redirect()->route('category.products.slug', ['slug' => $category->slug], 301);
                }
            } catch (\Exception $e) {
                // DB unavailable — fall through to render with category_id
            }
        }

        return $this->renderCategoryProducts($request, $category_id ? (int)$category_id : null);
    }

    public function categoryProductsBySlug(Request $request, string $slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();
            return $this->renderCategoryProducts($request, $category->id, $slug);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            // DB unavailable — render without category filter
            return $this->renderCategoryProducts($request, null, $slug);
        }
    }

    private function renderCategoryProducts(Request $request, ?int $category_id, ?string $slug = null)
    {
        $page    = $request->get('page', 1);
        $perPage = env('perPage', 10);
        $locale  = app()->getLocale();

        // Fetch categories from API for sidebar
        $catJson       = $this->apiGet('categories', ['lang' => $locale]);
        $apiCategories = collect($catJson['data'] ?? []);

        // Enrich API categories with slugs from DB (graceful fallback if DB unavailable)
        try {
            $dbSlugs = Category::whereIn('id', $apiCategories->pluck('id')->toArray())->pluck('slug', 'id');
        } catch (\Exception $e) {
            $dbSlugs = collect();
        }
        $categories = $apiCategories->map(function ($cat) use ($dbSlugs) {
            $cat = is_array($cat) ? (object)$cat : $cat;
            $cat->slug = $dbSlugs[$cat->id] ?? null;
            return $cat;
        });

        // Fetch products from API
        $params = ['page' => $page, 'per_page' => $perPage, 'lang' => $locale];
        if ($category_id) {
            $params['category_id'] = $category_id;
        }

        $prodJson     = $this->apiGet('products', $params);
        $productsData = $prodJson['data'] ?? [];

        // Build pagination path using slug route if available
        $paginationPath = $slug
            ? route('category.products.slug', ['slug' => $slug])
            : route('category.products');

        $products = new LengthAwarePaginator(
            collect($productsData),
            count($productsData),
            $perPage,
            $page,
            ['path' => $paginationPath, 'query' => $request->query()]
        );

        return view('site.products.categoryproducts', compact('products', 'category_id', 'categories', 'slug'));
    }

    public function Privacy()
    {
        $locale  = app()->getLocale();
        $json    = $this->apiGet('privacy', ['lang' => $locale]);
        $aboutUs = $json ? (object)($json['data'] ?? []) : null;

        return view('site.privacy', compact('aboutUs'));
    }

    public function anniversary()
    {
        return view('site.anniversary');
    }

    public function turkmenGips()
    {
        return view('site.turkmen_gips');
    }

    public function projects()
    {
        return view('site.projects');
    }

    public function search(Request $request)
    {
        $query   = trim($request->get('q', ''));
        $locale  = app()->getLocale();
        $results = collect();

        if (mb_strlen($query) >= 1) {
            // Try direct DB search first (faster, no HTTP overhead)
            try {
                $dbProducts = \App\Models\Product::where(function ($q) use ($query) {
                    $q->where('name_tk', 'LIKE', "%{$query}%")
                      ->orWhere('name_ru', 'LIKE', "%{$query}%")
                      ->orWhere('name_en', 'LIKE', "%{$query}%");
                })->limit(20)->get();

                $results = $dbProducts->map(function ($p) use ($locale) {
                    $name = match($locale) {
                        'ru'    => $p->name_ru,
                        'en'    => $p->name_en,
                        default => $p->name_tk,
                    };
                    return (object)[
                        'id'          => $p->id,
                        'name'        => $name ?: ($p->name_tk ?: $p->name_en),
                        'category_id' => $p->category_id,
                        'photos'      => (object)[
                            'thumb'    => $p->getProductThumbImage(),
                            'original' => $p->getProductCardImage(),
                        ],
                    ];
                });
            } catch (\Exception $e) {
                // DB unavailable — fallback to API /products?q=...
                $json     = $this->apiGet('products', ['q' => $query, 'lang' => $locale, 'per_page' => 20]);
                $apiItems = collect($json['data'] ?? []);

                $queryLower = mb_strtolower($query);
                $results = $apiItems->filter(function ($p) use ($queryLower) {
                    $p = is_array($p) ? (object)$p : $p;
                    return mb_strpos(mb_strtolower($p->name ?? ''), $queryLower) !== false;
                })->map(function ($p) {
                    $p      = is_array($p) ? (object)$p : $p;
                    $photos = is_array($p->photos ?? []) ? (object)($p->photos ?? []) : ($p->photos ?? (object)[]);
                    return (object)[
                        'id'          => $p->id ?? null,
                        'name'        => $p->name ?? '',
                        'category_id' => $p->category_id ?? null,
                        'photos'      => (object)[
                            'thumb'    => $photos->thumb ?? asset('images/placeholder.webp'),
                            'original' => $photos->original ?? asset('images/placeholder.webp'),
                        ],
                    ];
                })->values()->take(20);
            }
        }

        // Return JSON for AJAX/live search requests
        if (request()->wantsJson() || request()->get('format') === 'json') {
            return response()->json([
                'data' => $results->values()->toArray()
            ]);
        }

        return view('site.search', compact('query', 'results'));
    }
}

