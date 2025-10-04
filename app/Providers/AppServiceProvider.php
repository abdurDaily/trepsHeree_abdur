<?php

namespace App\Providers;

use App\Models\User;
use App\Models\MetaTag;
use App\Models\Blog\Blog;
use App\Models\Order\Order;
use Illuminate\Support\Str;
use App\Models\TrackerSetting;
use App\Models\Message\Message;
use App\Models\Category\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {

            // Get the current route path
            $slug = trim(request()->path(), '/');
            $slug = $slug === '' ? 'home' : $slug;

            $meta = null;

            // Check if it's a blog detail page
            if (request()->routeIs('fontend.blog.details')) {
                $blogSlug = request()->route('slug');
                $blog = Blog::with('category')->where('slug', $blogSlug)->first();

                if ($blog) {
                    $meta = (object)[
                        'meta_title' => $blog->meta_title ?? $blog->title,
                        'meta_description' => $blog->meta_description ?? strip_tags(Str::limit($blog->content, 160)),
                        'meta_keywords' => $blog->meta_keywords ?? '',
                        'meta_author' => $blog->author_name ?? 'Unknown',
                        'canonical_url' => url()->current(),
                        'robots_directives' => 'index, follow',
                        'og_title' => $blog->meta_title ?? $blog->title,
                        'og_description' => $blog->meta_description ?? strip_tags(Str::limit($blog->content, 160)),
                        'og_site_name' => config('app.name', 'Laravel'),
                        'og_type' => 'article',
                        'og_url' => url()->current(),
                        'og_image_path' => $blog->image ? asset('uploads/blogs/' . $blog->image) : null,
                        'twitter_card' => 'summary_large_image',
                        'twitter_title' => $blog->meta_title ?? $blog->title,
                        'twitter_description' => $blog->meta_description ?? strip_tags(Str::limit($blog->content, 160)),
                        'twitter_image_path' => $blog->image ? asset('uploads/blogs/' . $blog->image) : null,
                    ];
                }
            }

            // Check if it's a category page
            if (!$meta && request()->routeIs('fontend.blogs.byCategory')) {
                $categorySlug = request()->route('slug');
                $category = Category::where('slug', $categorySlug)->first();

                if ($category) {
                    $meta = (object)[
                        'meta_title' => $category->meta_title ?? $category->name,
                        'meta_description' => $category->meta_description ?? 'Latest blogs in ' . $category->name,
                        'meta_keywords' => $category->meta_keywords ?? '',
                        'meta_author' => 'Admin',
                        'canonical_url' => url()->current(),
                        'robots_directives' => 'index, follow',
                        'og_title' => $category->meta_title ?? $category->name,
                        'og_description' => $category->meta_description ?? 'Latest blogs in ' . $category->name,
                        'og_site_name' => config('app.name', 'Laravel'),
                        'og_type' => 'website',
                        'og_url' => url()->current(),
                        'og_image_path' => $category->thumbnail ? asset('uploads/categories/' . $category->thumbnail) : null,
                        'twitter_card' => 'summary_large_image',
                        'twitter_title' => $category->meta_title ?? $category->name,
                        'twitter_description' => $category->meta_description ?? 'Latest blogs in ' . $category->name,
                        'twitter_image_path' => $category->thumbnail ? asset('uploads/categories/' . $category->thumbnail) : null,
                    ];
                }
            }

            // Fallback default meta if nothing found
            if (!$meta) {
                $meta = MetaTag::first() ?? (object)[
                    'meta_title' => 'Default Site Title',
                    'meta_description' => 'Default description',
                    'meta_keywords' => 'keyword1, keyword2',
                    'meta_author' => 'Your Site Name',
                    'canonical_url' => url('/'),
                    'robots_directives' => 'index, follow',
                    'og_title' => 'Default Site Title',
                    'og_description' => 'Default description',
                    'og_site_name' => config('app.name', 'Laravel'),
                    'og_type' => 'website',
                    'og_url' => url('/'),
                    'og_image_path' => null,
                    'twitter_card' => 'summary_large_image',
                    'twitter_title' => 'Default Site Title',
                    'twitter_description' => 'Default description',
                    'twitter_image_path' => null,
                ];
            }

            $view->with('meta', $meta);

            // Tracker settings
            $tracker = TrackerSetting::first() ?? (object)[
                'google_tag_manager_id' => null,
                'fb_dataset_id' => null,
                'fb_access_token' => null,
                'fb_catalog' => null,
                'fb_test_event' => null,
            ];
            $view->with('tracker', $tracker);

            // Global unread messages
            $view->with('unreadCount', Message::whereNull('remark')->count());
            $view->with('unreadCountVisa', User::whereNull('remark')->where('status', 0)->count());


            $view->with('unreadCount', Message::whereNull('remark')->count());
            $view->with('unreadCountVisa', User::whereNull('remark')->where('status', 0)->count());

            // ✅ Global pending orders count
            $pendingOrdersCount = Order::where('status', 0)->count();
            $view->with('pendingOrdersCount', $pendingOrdersCount);
        });
    }
}
