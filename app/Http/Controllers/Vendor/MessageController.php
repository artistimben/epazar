<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorMessage;
use App\Models\VendorConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = Auth::user()->vendor;
        
        $query = VendorMessage::where('vendor_id', $vendor->id)
            ->whereNull('parent_id')
            ->with(['customer', 'order', 'replies']);
        
        // Filters
        if ($request->filled('status')) {
            if ($request->status == 'unread') {
                $query->where('is_read', false)->where('sender_type', 'customer');
            } elseif ($request->status == 'read') {
                $query->where('is_read', true)->orWhere('sender_type', 'vendor');
            }
        }
        
        $messages = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $unreadCount = VendorMessage::where('vendor_id', $vendor->id)
            ->where('sender_type', 'customer')
            ->where('is_read', false)
            ->count();
            
        $totalCount = VendorMessage::where('vendor_id', $vendor->id)
            ->whereNull('parent_id')
            ->count();
        
        return view('vendor.messages.index', compact('messages', 'unreadCount', 'totalCount'));
    }
    
    public function show($id): View
    {
        $vendor = Auth::user()->vendor;
        
        $message = VendorMessage::where('vendor_id', $vendor->id)
            ->with(['customer', 'order', 'replies.customer'])
            ->findOrFail($id);
        
        // Mark as read if sent by customer
        if ($message->sender_type == 'customer' && !$message->is_read) {
            $message->markAsRead();
        }
        
        // Mark replies as read
        foreach ($message->replies as $reply) {
            if ($reply->sender_type == 'customer' && !$reply->is_read) {
                $reply->markAsRead();
            }
        }
        
        return view('vendor.messages.show', compact('message'));
    }
    
    public function reply(Request $request, $id)
    {
        $vendor = Auth::user()->vendor;
        
        $parentMessage = VendorMessage::where('vendor_id', $vendor->id)->findOrFail($id);
        
        $request->validate([
            'message' => 'required|string',
            'attachments.*' => 'nullable|file|max:5120' // 5MB max
        ]);
        
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('message-attachments', 'public');
                $attachments[] = $path;
            }
        }
        
        VendorMessage::create([
            'vendor_id' => $vendor->id,
            'customer_id' => $parentMessage->customer_id,
            'order_id' => $parentMessage->order_id,
            'subject' => 'RE: ' . $parentMessage->subject,
            'message' => $request->message,
            'sender_type' => 'vendor',
            'parent_id' => $id,
            'attachments' => $attachments
        ]);
        
        return redirect()->route('vendor.messages.show', $id)
            ->with('success', 'Mesajınız gönderildi.');
    }
    
    public function compose(): View
    {
        return view('vendor.messages.compose');
    }
    
    public function send(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'order_id' => 'nullable|exists:orders,id',
            'attachments.*' => 'nullable|file|max:5120'
        ]);
        
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('message-attachments', 'public');
                $attachments[] = $path;
            }
        }
        
        VendorMessage::create([
            'vendor_id' => $vendor->id,
            'customer_id' => $request->customer_id,
            'order_id' => $request->order_id,
            'subject' => $request->subject,
            'message' => $request->message,
            'sender_type' => 'vendor',
            'attachments' => $attachments
        ]);
        
        return redirect()->route('vendor.messages.index')
            ->with('success', 'Mesajınız gönderildi.');
    }
    
    public function markAsRead($id)
    {
        $vendor = Auth::user()->vendor;
        
        $message = VendorMessage::where('vendor_id', $vendor->id)->findOrFail($id);
        $message->markAsRead();
        
        return response()->json(['success' => true]);
    }
    
    public function markAllAsRead()
    {
        $vendor = Auth::user()->vendor;
        
        VendorMessage::where('vendor_id', $vendor->id)
            ->where('sender_type', 'customer')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        
        return redirect()->route('vendor.messages.index')
            ->with('success', 'Tüm mesajlar okundu olarak işaretlendi.');
    }
}

