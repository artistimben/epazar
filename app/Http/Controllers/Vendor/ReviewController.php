<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = Review::where('vendor_id', $vendor->id)
            ->with(['product', 'user']);
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }
        
        if ($request->filled('has_response')) {
            if ($request->has_response == 'yes') {
                $query->withResponse();
            } else {
                $query->withoutResponse();
            }
        }
        
        $reviews = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $pendingCount = Review::where('vendor_id', $vendor->id)->pending()->count();
        $approvedCount = Review::where('vendor_id', $vendor->id)->approved()->count();
        $avgRating = Review::where('vendor_id', $vendor->id)
            ->approved()
            ->avg('rating');
        $totalReviews = Review::where('vendor_id', $vendor->id)->count();
        
        return view('vendor.reviews.index', compact(
            'reviews',
            'pendingCount',
            'approvedCount',
            'avgRating',
            'totalReviews'
        ));
    }
    
    public function show($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $review = Review::where('vendor_id', $vendor->id)
            ->with(['product', 'user', 'order'])
            ->findOrFail($id);
        
        return view('vendor.reviews.show', compact('review'));
    }
    
    public function approve($id)
    {
        $vendor = Auth::user()->vendor;
        
        $review = Review::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $review->update(['status' => 'approved']);
        
        return redirect()->route('vendor.reviews.show', $id)
            ->with('success', 'Yorum onaylandı.');
    }
    
    public function reject($id)
    {
        $vendor = Auth::user()->vendor;
        
        $review = Review::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->findOrFail($id);
        
        $review->update(['status' => 'rejected']);
        
        return redirect()->route('vendor.reviews.show', $id)
            ->with('success', 'Yorum reddedildi.');
    }
    
    public function respond(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $review = Review::where('vendor_id', $vendor->id)->findOrFail($id);
        
        $request->validate([
            'response' => 'required|string'
        ]);
        
        $review->update([
            'vendor_response' => $request->response,
            'responded_at' => now()
        ]);
        
        return redirect()->route('vendor.reviews.show', $id)
            ->with('success', 'Yanıtınız kaydedildi.');
    }
    
    public function deleteResponse($id)
    {
        $vendor = Auth::user()->vendor;
        
        $review = Review::where('vendor_id', $vendor->id)->findOrFail($id);
        
        $review->update([
            'vendor_response' => null,
            'responded_at' => null
        ]);
        
        return redirect()->route('vendor.reviews.show', $id)
            ->with('success', 'Yanıtınız silindi.');
    }
}

