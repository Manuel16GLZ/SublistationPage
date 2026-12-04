<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = Review::query()->with(['product', 'user'])->latest();

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'hidden') {
            $query->where('is_approved', false);
        }

        if ($q !== '') {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(function ($w) use ($like) {
                $w->where('author_name', 'like', $like)
                    ->orWhere('comment', 'like', $like)
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', $like)->orWhere('sku', 'like', $like));
            });
        }

        return view('admin.reviews.index', [
            'reviews' => $query->get(),
            'status' => $status,
            'q' => $q,
            'counts' => [
                'all' => Review::count(),
                'approved' => Review::where('is_approved', true)->count(),
                'hidden' => Review::where('is_approved', false)->count(),
            ],
        ]);
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);
        if ($review->product) {
            Review::syncProductStats($review->product);
        }

        return back()->with('admin_status', $review->is_approved
            ? 'Reseña aprobada y visible en la tienda.'
            : 'Reseña ocultada de la tienda.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $product = $review->product;
        $review->delete();
        if ($product) {
            Review::syncProductStats($product);
        }

        return back()->with('admin_status', 'Reseña eliminada permanentemente.');
    }
}
