<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MessagingController extends Controller
{
    /**
     * Display messaging dashboard
     */
    public function index()
    {
        $messagingStats = [
            'total_conversations' => 850,
            'active_conversations' => 125,
            'unread_messages' => 45,
            'total_messages' => 12500,
            'avg_response_time' => '15 dakika',
            'customer_satisfaction' => 94.2,
            'resolved_conversations' => 720,
            'pending_conversations' => 5
        ];
        
        $recentConversations = collect([
            [
                'id' => 1,
                'customer_name' => 'Ahmet Yılmaz',
                'customer_email' => 'ahmet@example.com',
                'subject' => 'Ürün hakkında soru',
                'status' => 'active',
                'priority' => 'medium',
                'last_message' => 'Teşekkürler, çok yardımcı oldunuz!',
                'last_message_time' => Carbon::now()->subMinutes(15),
                'unread_count' => 0,
                'assigned_agent' => 'Müşteri Temsilcisi 1',
                'created_at' => Carbon::now()->subHours(2)
            ],
            [
                'id' => 2,
                'customer_name' => 'Fatma Demir',
                'customer_email' => 'fatma@example.com',
                'subject' => 'Sipariş takibi',
                'status' => 'pending',
                'priority' => 'high',
                'last_message' => 'Siparişim ne zaman gelecek?',
                'last_message_time' => Carbon::now()->subMinutes(30),
                'unread_count' => 2,
                'assigned_agent' => null,
                'created_at' => Carbon::now()->subHours(4)
            ],
            [
                'id' => 3,
                'customer_name' => 'Mehmet Kaya',
                'customer_email' => 'mehmet@example.com',
                'subject' => 'Teknik destek',
                'status' => 'resolved',
                'priority' => 'low',
                'last_message' => 'Sorun çözüldü, teşekkürler!',
                'last_message_time' => Carbon::now()->subHours(6),
                'unread_count' => 0,
                'assigned_agent' => 'Teknik Destek',
                'created_at' => Carbon::now()->subDays(1)
            ],
            [
                'id' => 4,
                'customer_name' => 'Ayşe Özkan',
                'customer_email' => 'ayse@example.com',
                'subject' => 'Fatura sorusu',
                'status' => 'active',
                'priority' => 'medium',
                'last_message' => 'Faturamda bir hata var gibi görünüyor',
                'last_message_time' => Carbon::now()->subHour(),
                'unread_count' => 1,
                'assigned_agent' => 'Muhasebe',
                'created_at' => Carbon::now()->subHours(3)
            ]
        ]);
        
        return view('admin.messaging.index', compact('messagingStats', 'recentConversations'));
    }

    /**
     * Display conversations list
     */
    public function conversations()
    {
        $conversations = collect([
            [
                'id' => 1,
                'customer_name' => 'Ahmet Yılmaz',
                'customer_email' => 'ahmet@example.com',
                'subject' => 'Ürün hakkında soru',
                'status' => 'active',
                'priority' => 'medium',
                'last_message' => 'Teşekkürler, çok yardımcı oldunuz!',
                'last_message_time' => Carbon::now()->subMinutes(15),
                'unread_count' => 0,
                'assigned_agent' => 'Müşteri Temsilcisi 1',
                'created_at' => Carbon::now()->subHours(2),
                'messages_count' => 8,
                'customer_satisfaction' => 5
            ],
            [
                'id' => 2,
                'customer_name' => 'Fatma Demir',
                'customer_email' => 'fatma@example.com',
                'subject' => 'Sipariş takibi',
                'status' => 'pending',
                'priority' => 'high',
                'last_message' => 'Siparişim ne zaman gelecek?',
                'last_message_time' => Carbon::now()->subMinutes(30),
                'unread_count' => 2,
                'assigned_agent' => null,
                'created_at' => Carbon::now()->subHours(4),
                'messages_count' => 5,
                'customer_satisfaction' => null
            ],
            [
                'id' => 3,
                'customer_name' => 'Mehmet Kaya',
                'customer_email' => 'mehmet@example.com',
                'subject' => 'Teknik destek',
                'status' => 'resolved',
                'priority' => 'low',
                'last_message' => 'Sorun çözüldü, teşekkürler!',
                'last_message_time' => Carbon::now()->subHours(6),
                'unread_count' => 0,
                'assigned_agent' => 'Teknik Destek',
                'created_at' => Carbon::now()->subDays(1),
                'messages_count' => 12,
                'customer_satisfaction' => 5
            ],
            [
                'id' => 4,
                'customer_name' => 'Ayşe Özkan',
                'customer_email' => 'ayse@example.com',
                'subject' => 'Fatura sorusu',
                'status' => 'active',
                'priority' => 'medium',
                'last_message' => 'Faturamda bir hata var gibi görünüyor',
                'last_message_time' => Carbon::now()->subHour(),
                'unread_count' => 1,
                'assigned_agent' => 'Muhasebe',
                'created_at' => Carbon::now()->subHours(3),
                'messages_count' => 6,
                'customer_satisfaction' => null
            ]
        ]);
        
        return view('admin.messaging.conversations', compact('conversations'));
    }

    /**
     * Send message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer',
            'message' => 'required|string|max:2000',
            'message_type' => 'string|in:text,image,file'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mesaj başarıyla gönderildi!'
        ]);
    }

    /**
     * Assign conversation to agent
     */
    public function assignConversation(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|integer|exists:users,id'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Konuşma başarıyla atandı!'
        ]);
    }

    /**
     * Mark conversation as resolved
     */
    public function resolveConversation($id)
    {
        return response()->json([
            'success' => true,
            'message' => 'Konuşma çözüldü olarak işaretlendi!'
        ]);
    }

    /**
     * Get conversation details
     */
    public function getConversation($id)
    {
        $conversation = [
            'id' => $id,
            'customer_name' => 'Ahmet Yılmaz',
            'customer_email' => 'ahmet@example.com',
            'subject' => 'Ürün hakkında soru',
            'status' => 'active',
            'assigned_agent' => 'Müşteri Temsilcisi 1'
        ];
        
        $messages = collect([
            [
                'id' => 1,
                'sender_type' => 'customer',
                'sender_name' => 'Ahmet Yılmaz',
                'message' => 'Merhaba, bu ürün hakkında bilgi alabilir miyim?',
                'created_at' => Carbon::now()->subHours(2),
                'message_type' => 'text'
            ],
            [
                'id' => 2,
                'sender_type' => 'agent',
                'sender_name' => 'Müşteri Temsilcisi 1',
                'message' => 'Tabii ki! Hangi ürün hakkında bilgi almak istiyorsunuz?',
                'created_at' => Carbon::now()->subHours(2)->addMinutes(5),
                'message_type' => 'text'
            ],
            [
                'id' => 3,
                'sender_type' => 'customer',
                'sender_name' => 'Ahmet Yılmaz',
                'message' => 'iPhone 15 Pro modeli hakkında bilgi almak istiyorum.',
                'created_at' => Carbon::now()->subHours(1)->addMinutes(30),
                'message_type' => 'text'
            ],
            [
                'id' => 4,
                'sender_type' => 'agent',
                'sender_name' => 'Müşteri Temsilcisi 1',
                'message' => 'iPhone 15 Pro özellikleri:\n\n- 6.1 inç Super Retina XDR ekran\n- A17 Pro çip\n- 48MP ana kamera\n- 128GB depolama\n- Fiyat: 89.999 TL\n\nBaşka sorunuz var mı?',
                'created_at' => Carbon::now()->subHour(),
                'message_type' => 'text'
            ],
            [
                'id' => 5,
                'sender_type' => 'customer',
                'sender_name' => 'Ahmet Yılmaz',
                'message' => 'Teşekkürler, çok yardımcı oldunuz!',
                'created_at' => Carbon::now()->subMinutes(15),
                'message_type' => 'text'
            ]
        ]);
        
        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages
        ]);
    }
}
