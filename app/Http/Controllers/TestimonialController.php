<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\StoreTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;

class TestimonialController extends Controller
{
    /**
     * Store a new testimonial and wait for approval.
     */
    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        Testimonial::query()->create([
            'author_name' => $request->string('author_name')->trim()->value(),
            'author_title' => $request->filled('author_title')
                ? $request->string('author_title')->trim()->value()
                : null,
            'rating' => $request->integer('rating'),
            'body' => $request->string('body')->trim()->value(),
            'is_approved' => false,
        ]);

        return redirect()
            ->route('testimonials')
            ->with('status', 'نظر شما ثبت شد و پس از تأیید در این صفحه نمایش داده می‌شود.');
    }
}
