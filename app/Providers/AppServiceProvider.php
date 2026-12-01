<?php

namespace App\Providers;

use App\Models\BlogPost;
use App\Models\WorkItem;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer([
            'layouts.portfolio',
            'portfolio.show',
            'portfolio.work',
            'portfolio.blog',
            'portfolio.blog-index',
            'errors.404',
        ], function (BladeView $view): void {
            $locale = request()->attributes->get('portfolio_locale') === 'en' ? 'en' : 'id';
            app()->setLocale($locale);
            $hasPublishedPosts = BlogPost::query()->published()->exists();
            $navigation = [];

            foreach (['beranda', 'tentang', 'pengalaman', 'pendidikan', 'portofolio', 'blog', 'kontak'] as $section) {
                if ($section === 'blog' && ! $hasPublishedPosts) {
                    continue;
                }

                $sectionConfig = config('portfolio-editor.'.$section);
                $sectionConfig['label'] = __('portfolio.nav.'.$section);
                $navigation[$section] = $sectionConfig;
            }

            $viewData = $view->getData();
            $localeSwitchUrls = $this->resolveLocaleSwitchUrls($viewData);

            $view->with([
                'locale' => $locale,
                'navigation' => $navigation,
                'homeRoute' => $locale === 'en' ? route('en.home') : route('home'),
                'cvRoute' => $locale === 'en' ? route('en.cv.download') : route('cv.download'),
                'blogIndexRoute' => $locale === 'en' ? route('en.blog.index') : route('blog.index'),
                'localeSwitchUrls' => $localeSwitchUrls,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $viewData
     * @return array{id: string, en: string}
     */
    private function resolveLocaleSwitchUrls(array $viewData): array
    {
        if (($viewData['work'] ?? null) instanceof WorkItem) {
            $work = $viewData['work'];

            return [
                'id' => $work->detailUrl('id'),
                'en' => $work->detailUrl('en'),
            ];
        }

        if (($viewData['post'] ?? null) instanceof BlogPost) {
            $post = $viewData['post'];

            return [
                'id' => route('blog.show', $post),
                'en' => route('en.blog.show', $post),
            ];
        }

        $routeName = request()->route()?->getName();

        if (in_array($routeName, ['blog.index', 'en.blog.index'], true)) {
            $activeCategory = is_string($viewData['activeCategory'] ?? null) ? $viewData['activeCategory'] : '';
            $params = $activeCategory !== '' ? ['kategori' => $activeCategory] : [];

            return [
                'id' => route('blog.index', $params),
                'en' => route('en.blog.index', $params),
            ];
        }

        return [
            'id' => route('home'),
            'en' => route('en.home'),
        ];
    }
}
