<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $xml = Cache::remember('sitemap', now()->addDay(), function () {
            $sitemap = Sitemap::create()
                ->add(Url::create('/')->setPriority(1.0))
                ->add(Url::create('/cho-thue')->setPriority(0.9))
                ->add(Url::create('/gioi-thieu')->setPriority(0.7))
                ->add(Url::create('/lien-he')->setPriority(0.7));

            Product::active()->get()->each(fn($p) =>
                $sitemap->add(
                    Url::create("/san-pham/{$p->slug}")
                        ->setLastModificationDate($p->updated_at)
                        ->setPriority(0.8)
                )
            );

            return $sitemap->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
