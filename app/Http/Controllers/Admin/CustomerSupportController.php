<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CustomerSupportController extends Controller
{
    /**
     * Display customer support dashboard
     */
    public function index()
    {
        $supportStats = [
            'total_tickets' => 1250,
            'open_tickets' => 85,
            'closed_tickets' => 1100,
            'pending_tickets' => 65,
            'avg_response_time' => '2.5 saat',
            'satisfaction_rate' => 92.5,
            'first_response_time' => '1.2 saat',
            'resolution_rate' => 88.0
        ];
        
        $recentTickets = collect([
            [
                'id' => 1,
                'ticket_number' => 'TK-2024-001',
                'customer_name' => 'Ahmet Yılmaz',
                'customer_email' => 'ahmet@example.com',
                'subject' => 'Siparişim nerede?',
                'priority' => 'high',
                'status' => 'open',
                'category' => 'siparis',
                'created_at' => Carbon::now()->subHours(2),
                'last_reply' => Carbon::now()->subMinutes(30),
                'assigned_to' => 'Müşteri Temsilcisi 1'
            ],
            [
                'id' => 2,
                'ticket_number' => 'TK-2024-002',
                'customer_name' => 'Fatma Demir',
                'customer_email' => 'fatma@example.com',
                'subject' => 'Ürün iadesi nasıl yapılır?',
                'priority' => 'medium',
                'status' => 'pending',
                'category' => 'iade',
                'created_at' => Carbon::now()->subHours(5),
                'last_reply' => Carbon::now()->subHours(1),
                'assigned_to' => 'Müşteri Temsilcisi 2'
            ],
            [
                'id' => 3,
                'ticket_number' => 'TK-2024-003',
                'customer_name' => 'Mehmet Kaya',
                'customer_email' => 'mehmet@example.com',
                'subject' => 'Hesabım kilitlendi',
                'priority' => 'critical',
                'status' => 'open',
                'category' => 'hesap',
                'created_at' => Carbon::now()->subHours(1),
                'last_reply' => null,
                'assigned_to' => null
            ],
            [
                'id' => 4,
                'ticket_number' => 'TK-2024-004',
                'customer_name' => 'Ayşe Özkan',
                'customer_email' => 'ayse@example.com',
                'subject' => 'Fatura sorunu',
                'priority' => 'low',
                'status' => 'closed',
                'category' => 'fatura',
                'created_at' => Carbon::now()->subDays(2),
                'last_reply' => Carbon::now()->subDays(1),
                'assigned_to' => 'Müşteri Temsilcisi 1'
            ]
        ]);
        
        return view('admin.customer-support.index', compact('supportStats', 'recentTickets'));
    }

    /**
     * Display tickets list
     */
    public function tickets()
    {
        $tickets = collect([
            [
                'id' => 1,
                'ticket_number' => 'TK-2024-001',
                'customer_name' => 'Ahmet Yılmaz',
                'customer_email' => 'ahmet@example.com',
                'subject' => 'Siparişim nerede?',
                'priority' => 'high',
                'status' => 'open',
                'category' => 'siparis',
                'created_at' => Carbon::now()->subHours(2),
                'last_reply' => Carbon::now()->subMinutes(30),
                'assigned_to' => 'Müşteri Temsilcisi 1',
                'messages_count' => 3,
                'customer_satisfaction' => null
            ],
            [
                'id' => 2,
                'ticket_number' => 'TK-2024-002',
                'customer_name' => 'Fatma Demir',
                'customer_email' => 'fatma@example.com',
                'subject' => 'Ürün iadesi nasıl yapılır?',
                'priority' => 'medium',
                'status' => 'pending',
                'category' => 'iade',
                'created_at' => Carbon::now()->subHours(5),
                'last_reply' => Carbon::now()->subHours(1),
                'assigned_to' => 'Müşteri Temsilcisi 2',
                'messages_count' => 5,
                'customer_satisfaction' => null
            ],
            [
                'id' => 3,
                'ticket_number' => 'TK-2024-003',
                'customer_name' => 'Mehmet Kaya',
                'customer_email' => 'mehmet@example.com',
                'subject' => 'Hesabım kilitlendi',
                'priority' => 'critical',
                'status' => 'open',
                'category' => 'hesap',
                'created_at' => Carbon::now()->subHours(1),
                'last_reply' => null,
                'assigned_to' => null,
                'messages_count' => 1,
                'customer_satisfaction' => null
            ],
            [
                'id' => 4,
                'ticket_number' => 'TK-2024-004',
                'customer_name' => 'Ayşe Özkan',
                'customer_email' => 'ayse@example.com',
                'subject' => 'Fatura sorunu',
                'priority' => 'low',
                'status' => 'closed',
                'category' => 'fatura',
                'created_at' => Carbon::now()->subDays(2),
                'last_reply' => Carbon::now()->subDays(1),
                'assigned_to' => 'Müşteri Temsilcisi 1',
                'messages_count' => 4,
                'customer_satisfaction' => 5
            ]
        ]);
        
        return view('admin.customer-support.tickets', compact('tickets'));
    }

    /**
     * Show specific ticket
     */
    public function showTicket($id)
    {
        $ticket = [
            'id' => $id,
            'ticket_number' => 'TK-2024-00' . $id,
            'customer_name' => 'Ahmet Yılmaz',
            'customer_email' => 'ahmet@example.com',
            'subject' => 'Siparişim nerede?',
            'priority' => 'high',
            'status' => 'open',
            'category' => 'siparis',
            'created_at' => Carbon::now()->subHours(2),
            'assigned_to' => 'Müşteri Temsilcisi 1',
            'description' => '3 gün önce verdiğim siparişim henüz gelmedi. Takip numarası ile kontrol ettiğimde "kargoya verildi" yazıyor ama 3 gündür hareket yok. Ne zaman gelecek?'
        ];
        
        $messages = collect([
            [
                'id' => 1,
                'sender_type' => 'customer',
                'sender_name' => 'Ahmet Yılmaz',
                'message' => '3 gün önce verdiğim siparişim henüz gelmedi. Takip numarası ile kontrol ettiğimde "kargoya verildi" yazıyor ama 3 gündür hareket yok. Ne zaman gelecek?',
                'created_at' => Carbon::now()->subHours(2),
                'attachments' => []
            ],
            [
                'id' => 2,
                'sender_type' => 'support',
                'sender_name' => 'Müşteri Temsilcisi 1',
                'message' => 'Merhaba Ahmet Bey,\n\nSiparişinizle ilgili durumu kontrol ettim. Kargo firması ile iletişime geçerek güncel durumu öğreneceğim. En kısa sürede size bilgi vereceğim.\n\nSaygılarımla',
                'created_at' => Carbon::now()->subHour(),
                'attachments' => []
            ],
            [
                'id' => 3,
                'sender_type' => 'support',
                'sender_name' => 'Müşteri Temsilcisi 1',
                'message' => 'Ahmet Bey,\n\nKargo firmasından aldığım bilgiye göre, siparişiniz bugün teslim edilecek. Takip numaranız: 1234567890\n\nHerhangi bir sorunuz olursa çekinmeden yazabilirsiniz.',
                'created_at' => Carbon::now()->subMinutes(30),
                'attachments' => []
            ]
        ]);
        
        return view('admin.customer-support.ticket-detail', compact('ticket', 'messages'));
    }

    /**
     * Reply to ticket
     */
    public function replyTicket(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'status' => 'nullable|string|in:open,pending,closed',
            'priority' => 'nullable|string|in:low,medium,high,critical'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Yanıt başarıyla gönderildi!'
        ]);
    }

    /**
     * Assign ticket to agent
     */
    public function assignTicket(Request $request, $id)
    {
        $request->validate([
            'agent_id' => 'required|integer|exists:users,id'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket başarıyla atandı!'
        ]);
    }

    /**
     * Update ticket status
     */
    public function updateTicketStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:open,pending,closed'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticket durumu güncellendi!'
        ]);
    }
}
