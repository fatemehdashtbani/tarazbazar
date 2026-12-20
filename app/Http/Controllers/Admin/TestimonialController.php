<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * List testimonials with a moderation filter.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');

        if (! in_array($status, ['all', 'pending', 'approved', 'rejected'], true)) {
            $status = 'all';
        }

        $testimonials = Testimonial::query()
            ->when($status === 'pending', fn ($query) => $query->pending())
            ->when($status === 'approved', fn ($query) => $query->where('is_approved', true))
            ->when($status === 'rejected', fn ($query) => $query->whereNotNull('rejected_at'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'status' => $status,
            'counts' => [
                'all' => Testimonial::query()->count(),
                'pending' => Testimonial::query()->pending()->count(),
                'approved' => Testimonial::query()->where('is_approved', true)->count(),
                'rejected' => Testimonial::query()->whereNotNull('rejected_at')->count(),
            ],
        ]);
    }

    /**
     * Approve a testimonial for public display.
     */
    public function approve(Request $request, Testimonial $testimonial, AuditLogger $audit): RedirectResponse
    {
        $testimonial->update([
            'is_approved' => true,
            'rejected_at' => null,
        ]);

        $audit->record(null, $request->user(), 'testimonial.approved', $testimonial, [
            'author_name' => $testimonial->author_name,
            'rating' => $testimonial->rating,
        ]);

        return redirect()
            ->route('admin.testimonials.index', $request->query())
            ->with('status', 'نظر تایید شد و در صفحه اصلی نمایش داده می‌شود.');
    }

    /**
     * Reject a testimonial so it stays hidden from the public pages.
     */
    public function reject(Request $request, Testimonial $testimonial, AuditLogger $audit): RedirectResponse
    {
        $testimonial->update([
            'is_approved' => false,
            'rejected_at' => now(),
        ]);

        $audit->record(null, $request->user(), 'testimonial.rejected', $testimonial, [
            'author_name' => $testimonial->author_name,
            'rating' => $testimonial->rating,
        ]);

        return redirect()
            ->route('admin.testimonials.index', $request->query())
            ->with('status', 'نظر رد شد و نمایش داده نمی‌شود.');
    }
}
