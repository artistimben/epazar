<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Review Controller - Değerlendirme ve Puanlama Sistemi
 * 
 * Features:
 * - Product reviews
 * - Vendor reviews
 * - Rating system
 * - Review moderation
 * - Review analytics
 * - Review templates
 */
class ReviewController extends Controller
{
    /**
     * Display product reviews
     */
    public function index(Request $request): View
    {
        $productId = $request->get('product_id');
        
        if (!$productId) {
            abort(400, 'Ürün ID gerekli');
        }

        $query = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->where('reviews.product_id', $productId)
            ->where('reviews.status', 'approved')
            ->select('reviews.*', 'users.name as user_name', 'users.avatar');

        // Filter by rating
        if ($request->has('rating') && $request->rating) {
            $query->where('reviews.rating', $request->rating);
        }

        // Sort options
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'newest':
                $query->orderBy('reviews.created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('reviews.created_at', 'asc');
                break;
            case 'highest_rating':
                $query->orderBy('reviews.rating', 'desc');
                break;
            case 'lowest_rating':
                $query->orderBy('reviews.rating', 'asc');
                break;
            case 'most_helpful':
                $query->orderBy('reviews.helpful_count', 'desc');
                break;
        }

        $reviews = $query->paginate(10);

        // Get product info
        $product = DB::table('products')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->where('products.id', $productId)
            ->select('products.*', 'vendors.business_name')
            ->first();

        // Get rating statistics
        $ratingStats = $this->getRatingStatistics($productId);

        return view('reviews.index', compact('reviews', 'product', 'ratingStats'));
    }

    /**
     * Create new review
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $userId = Auth::id();

        // Check if user has already reviewed this product
        $existingReview = DB::table('reviews')
            ->where('user_id', $userId)
            ->where('product_id', $request->product_id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'Bu ürün için zaten değerlendirme yaptınız.',
            ], 400);
        }

        // Check if user has purchased this product
        $hasPurchased = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', $userId)
            ->where('order_items.product_id', $request->product_id)
            ->where('orders.status', 'delivered')
            ->exists();

        if (!$hasPurchased) {
            return response()->json([
                'success' => false,
                'message' => 'Bu ürünü satın almadığınız için değerlendirme yapamazsınız.',
            ], 400);
        }

        try {
            // Create review
            $reviewId = DB::table('reviews')->insertGetId([
                'user_id' => $userId,
                'product_id' => $request->product_id,
                'rating' => $request->rating,
                'title' => $request->title,
                'comment' => $request->comment,
                'status' => 'pending', // Requires moderation
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('images/reviews/' . $reviewId), $filename);
                    $images[] = $filename;
                }
                
                DB::table('reviews')
                    ->where('id', $reviewId)
                    ->update(['images' => json_encode($images)]);
            }

            // Update product rating
            $this->updateProductRating($request->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirmeniz gönderildi. Onay bekliyor.',
                'review_id' => $reviewId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update review
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $userId = Auth::id();
        
        $review = DB::table('reviews')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        try {
            // Update review
            DB::table('reviews')
                ->where('id', $id)
                ->update([
                    'rating' => $request->rating,
                    'title' => $request->title,
                    'comment' => $request->comment,
                    'status' => 'pending', // Requires re-moderation
                    'updated_at' => now(),
                ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $filename = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('images/reviews/' . $id), $filename);
                    $images[] = $filename;
                }
                
                DB::table('reviews')
                    ->where('id', $id)
                    ->update(['images' => json_encode($images)]);
            }

            // Update product rating
            $this->updateProductRating($review->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirmeniz güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete review
     */
    public function delete($id): JsonResponse
    {
        $userId = Auth::id();
        
        $review = DB::table('reviews')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        try {
            // Delete review
            DB::table('reviews')->where('id', $id)->delete();

            // Update product rating
            $this->updateProductRating($review->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirmeniz silindi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme silinirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mark review as helpful
     */
    public function markHelpful($id): JsonResponse
    {
        $userId = Auth::id();
        
        $review = DB::table('reviews')->where('id', $id)->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        // Check if user has already marked this review as helpful
        $existingHelpful = DB::table('review_helpful')
            ->where('user_id', $userId)
            ->where('review_id', $id)
            ->first();

        if ($existingHelpful) {
            return response()->json([
                'success' => false,
                'message' => 'Bu değerlendirmeyi zaten yararlı olarak işaretlediniz.',
            ], 400);
        }

        try {
            // Mark as helpful
            DB::table('review_helpful')->insert([
                'user_id' => $userId,
                'review_id' => $id,
                'created_at' => now(),
            ]);

            // Update helpful count
            DB::table('reviews')
                ->where('id', $id)
                ->increment('helpful_count');

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirme yararlı olarak işaretlendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Report review
     */
    public function report(Request $request, $id): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $userId = Auth::id();
        
        $review = DB::table('reviews')->where('id', $id)->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        // Check if user has already reported this review
        $existingReport = DB::table('review_reports')
            ->where('user_id', $userId)
            ->where('review_id', $id)
            ->first();

        if ($existingReport) {
            return response()->json([
                'success' => false,
                'message' => 'Bu değerlendirmeyi zaten rapor ettiniz.',
            ], 400);
        }

        try {
            // Create report
            DB::table('review_reports')->insert([
                'user_id' => $userId,
                'review_id' => $id,
                'reason' => $request->reason,
                'description' => $request->description,
                'status' => 'pending',
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirme rapor edildi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Rapor gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get rating statistics for product
     */
    public function getRatingStatistics($productId): array
    {
        $stats = DB::table('reviews')
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->select(
                DB::raw('COUNT(*) as total_reviews'),
                DB::raw('AVG(rating) as average_rating'),
                DB::raw('SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star'),
                DB::raw('SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star'),
                DB::raw('SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star'),
                DB::raw('SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star'),
                DB::raw('SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star')
            )
            ->first();

        return [
            'total_reviews' => $stats->total_reviews ?? 0,
            'average_rating' => round($stats->average_rating ?? 0, 1),
            'rating_distribution' => [
                '5' => $stats->five_star ?? 0,
                '4' => $stats->four_star ?? 0,
                '3' => $stats->three_star ?? 0,
                '2' => $stats->two_star ?? 0,
                '1' => $stats->one_star ?? 0,
            ],
        ];
    }

    /**
     * Update product rating
     */
    private function updateProductRating($productId): void
    {
        $stats = DB::table('reviews')
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->select(
                DB::raw('COUNT(*) as total_reviews'),
                DB::raw('AVG(rating) as average_rating')
            )
            ->first();

        DB::table('products')
            ->where('id', $productId)
            ->update([
                'rating' => round($stats->average_rating ?? 0, 1),
                'review_count' => $stats->total_reviews ?? 0,
                'updated_at' => now(),
            ]);
    }

    /**
     * Get user's reviews
     */
    public function getUserReviews(Request $request): View
    {
        $userId = Auth::id();
        
        $query = DB::table('reviews')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->where('reviews.user_id', $userId)
            ->select('reviews.*', 'products.name as product_name', 'products.main_image');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('reviews.status', $request->status);
        }

        $reviews = $query->orderBy('reviews.created_at', 'desc')
                        ->paginate(10);

        return view('reviews.user', compact('reviews'));
    }

    /**
     * Admin: Moderate reviews
     */
    public function moderate(Request $request): View
    {
        $query = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->select('reviews.*', 'users.name as user_name', 'products.name as product_name');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('reviews.status', $request->status);
        }

        $reviews = $query->orderBy('reviews.created_at', 'desc')
                        ->paginate(20);

        return view('admin.reviews.moderate', compact('reviews'));
    }

    /**
     * Admin: Approve review
     */
    public function approve($id): JsonResponse
    {
        $review = DB::table('reviews')->where('id', $id)->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        try {
            // Approve review
            DB::table('reviews')
                ->where('id', $id)
                ->update([
                    'status' => 'approved',
                    'updated_at' => now(),
                ]);

            // Update product rating
            $this->updateProductRating($review->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirme onaylandı.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin: Reject review
     */
    public function reject(Request $request, $id): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $review = DB::table('reviews')->where('id', $id)->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Değerlendirme bulunamadı.',
            ], 404);
        }

        try {
            // Reject review
            DB::table('reviews')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'rejection_reason' => $request->reason,
                    'updated_at' => now(),
                ]);

            // Update product rating
            $this->updateProductRating($review->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Değerlendirme reddedildi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'İşlem sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get review analytics
     */
    public function getAnalytics(): JsonResponse
    {
        $analytics = [
            'total_reviews' => DB::table('reviews')->count(),
            'approved_reviews' => DB::table('reviews')->where('status', 'approved')->count(),
            'pending_reviews' => DB::table('reviews')->where('status', 'pending')->count(),
            'rejected_reviews' => DB::table('reviews')->where('status', 'rejected')->count(),
            'average_rating' => DB::table('reviews')->where('status', 'approved')->avg('rating'),
            'reviews_by_rating' => DB::table('reviews')
                ->where('status', 'approved')
                ->select('rating', DB::raw('COUNT(*) as count'))
                ->groupBy('rating')
                ->orderBy('rating', 'desc')
                ->get(),
            'recent_reviews' => DB::table('reviews')
                ->join('users', 'reviews.user_id', '=', 'users.id')
                ->join('products', 'reviews.product_id', '=', 'products.id')
                ->select('reviews.*', 'users.name as user_name', 'products.name as product_name')
                ->orderBy('reviews.created_at', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'analytics' => $analytics,
        ]);
    }
}
