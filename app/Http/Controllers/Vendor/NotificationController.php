<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        $query = Notification::where('user_id', $user->id);
        
        // Filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            if ($request->status == 'unread') {
                $query->unread();
            } elseif ($request->status == 'read') {
                $query->read();
            }
        }
        
        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $unreadCount = Notification::where('user_id', $user->id)->unread()->count();
        $totalCount = Notification::where('user_id', $user->id)->count();
        $highPriorityCount = Notification::where('user_id', $user->id)
            ->unread()
            ->highPriority()
            ->count();
        
        return view('vendor.notifications.index', compact(
            'notifications',
            'unreadCount',
            'totalCount',
            'highPriorityCount'
        ));
    }
    
    public function markAsRead($id)
    {
        $user = Auth::user();
        
        $notification = Notification::where('user_id', $user->id)->findOrFail($id);
        $notification->markAsRead();
        
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->back()->with('success', 'Bildirim okundu olarak işaretlendi.');
    }
    
    public function markAsUnread($id)
    {
        $user = Auth::user();
        
        $notification = Notification::where('user_id', $user->id)->findOrFail($id);
        $notification->markAsUnread();
        
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->back()->with('success', 'Bildirim okunmadı olarak işaretlendi.');
    }
    
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        Notification::where('user_id', $user->id)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        
        return redirect()->back()->with('success', 'Tüm bildirimler okundu olarak işaretlendi.');
    }
    
    public function deleteAll()
    {
        $user = Auth::user();
        
        Notification::where('user_id', $user->id)->delete();
        
        return redirect()->route('vendor.notifications.index')
            ->with('success', 'Tüm bildirimler silindi.');
    }
    
    public function delete($id)
    {
        $user = Auth::user();
        
        $notification = Notification::where('user_id', $user->id)->findOrFail($id);
        $notification->delete();
        
        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->back()->with('success', 'Bildirim silindi.');
    }
    
    public function getUnreadCount()
    {
        $user = Auth::user();
        
        $count = Notification::where('user_id', $user->id)->unread()->count();
        
        return response()->json(['count' => $count]);
    }
    
    public function getLatest()
    {
        $user = Auth::user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return response()->json($notifications);
    }
}

