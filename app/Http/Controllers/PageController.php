<?php

namespace App\Http\Controllers;

use App\Enums\StoreStatus;
use App\Models\Product;
use App\Models\Store;
use App\Models\Testimonial;
use App\Support\PlanSettings;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $averageRating = Testimonial::query()->approved()->avg('rating');

        return view('welcome', [
            'stats' => [
                'activeStores' => Store::query()->where('status', StoreStatus::Active->value)->count(),
                'products' => Product::query()->count(),
                'satisfaction' => $averageRating === null
                    ? 0
                    : (int) round((float) $averageRating / 5 * 100),
            ],
            'testimonials' => Testimonial::query()
                ->approved()
                ->latest()
                ->take(3)
                ->get(),
            'proAnnualPrice' => $this->proAnnualPrice(),
        ]);
    }

    public function about(): View
    {
        return view('about');
    }

    public function features(): View
    {
        return view('features');
    }

    public function support(): View
    {
        return view('support');
    }

    public function plans(): View
    {
        return view('plans', [
            'proAnnualPrice' => $this->proAnnualPrice(),
        ]);
    }

    public function faq(): View
    {
        return view('faq', [
            'proAnnualPrice' => $this->proAnnualPrice(),
        ]);
    }

    public function testimonials(): View
    {
        return view('testimonials', [
            'testimonials' => Testimonial::query()
                ->approved()
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Get the saved annual Pro price in toman.
     */
    private function proAnnualPrice(): int
    {
        return app(PlanSettings::class)->proAnnualPriceToman();
    }
}
