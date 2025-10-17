<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Notification Controller - Bildirim Sistemi
 * 
 * Features:
 * - Real-time notifications
 * - Email notifications
 * - SMS notifications
 * - Push notifications
 * - Notification templates
 * - Notification preferences
 */
class NotificationController extends Controller
{
    /**
     * Get user notifications
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        
        $query = DB::table('notifications')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc');

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('is_read', $request->status === 'read');
        }

        $notifications = $query->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount(): JsonResponse
    {
        $userId = Auth::id();
        
        $count = DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id): JsonResponse
    {
        $userId = Auth::id();
        
        $updated = DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Bildirim okundu olarak işaretlendi.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Bildirim bulunamadı.',
            ], 404);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(): JsonResponse
    {
        $userId = Auth::id();
        
        DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Tüm bildirimler okundu olarak işaretlendi.',
        ]);
    }

    /**
     * Delete notification
     */
    public function delete($id): JsonResponse
    {
        $userId = Auth::id();
        
        $deleted = DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Bildirim silindi.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Bildirim bulunamadı.',
            ], 404);
        }
    }

    /**
     * Send notification
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'data' => 'nullable|array',
            'channels' => 'required|array',
            'channels.*' => 'in:database,email,sms,push',
        ]);

        try {
            $notificationId = DB::table('notifications')->insertGetId([
                'user_id' => $request->user_id,
                'type' => $request->type,
                'title' => $request->title,
                'message' => $request->message,
                'data' => json_encode($request->data ?? []),
                'channels' => json_encode($request->channels),
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Send through specified channels
            foreach ($request->channels as $channel) {
                $this->sendThroughChannel($channel, $request->user_id, $request->title, $request->message, $request->data ?? []);
            }

            return response()->json([
                'success' => true,
                'message' => 'Bildirim başarıyla gönderildi.',
                'notification_id' => $notificationId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bildirim gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send bulk notifications
     */
    public function sendBulk(Request $request): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'data' => 'nullable|array',
            'channels' => 'required|array',
            'channels.*' => 'in:database,email,sms,push',
        ]);

        try {
            $notifications = [];
            $now = now();

            foreach ($request->user_ids as $userId) {
                $notifications[] = [
                    'user_id' => $userId,
                    'type' => $request->type,
                    'title' => $request->title,
                    'message' => $request->message,
                    'data' => json_encode($request->data ?? []),
                    'channels' => json_encode($request->channels),
                    'is_read' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('notifications')->insert($notifications);

            // Send through specified channels
            foreach ($request->user_ids as $userId) {
                foreach ($request->channels as $channel) {
                    $this->sendThroughChannel($channel, $userId, $request->title, $request->message, $request->data ?? []);
                }
            }

            return response()->json([
                'success' => true,
                'message' => count($request->user_ids) . ' kullanıcıya bildirim gönderildi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Toplu bildirim gönderilirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send notification through specific channel
     */
    private function sendThroughChannel(string $channel, int $userId, string $title, string $message, array $data): void
    {
        switch ($channel) {
            case 'database':
                // Already handled in the main send method
                break;
            case 'email':
                $this->sendEmailNotification($userId, $title, $message, $data);
                break;
            case 'sms':
                $this->sendSmsNotification($userId, $title, $message, $data);
                break;
            case 'push':
                $this->sendPushNotification($userId, $title, $message, $data);
                break;
        }
    }

    /**
     * Send email notification
     */
    private function sendEmailNotification(int $userId, string $title, string $message, array $data): void
    {
        $user = DB::table('users')->where('id', $userId)->first();
        
        if ($user && $user->email) {
            // Log email notification
            DB::table('notification_logs')->insert([
                'user_id' => $userId,
                'channel' => 'email',
                'title' => $title,
                'message' => $message,
                'data' => json_encode($data),
                'status' => 'sent',
                'created_at' => now(),
            ]);

            // In real implementation, use Laravel Mail
            // Mail::to($user->email)->send(new NotificationMail($title, $message, $data));
        }
    }

    /**
     * Send SMS notification
     */
    private function sendSmsNotification(int $userId, string $title, string $message, array $data): void
    {
        $user = DB::table('users')->where('id', $userId)->first();
        
        if ($user && $user->phone) {
            // Log SMS notification
            DB::table('notification_logs')->insert([
                'user_id' => $userId,
                'channel' => 'sms',
                'title' => $title,
                'message' => $message,
                'data' => json_encode($data),
                'status' => 'sent',
                'created_at' => now(),
            ]);

            // In real implementation, use SMS service like Twilio
            // SMS::send($user->phone, $message);
        }
    }

    /**
     * Send push notification
     */
    private function sendPushNotification(int $userId, string $title, string $message, array $data): void
    {
        // Log push notification
        DB::table('notification_logs')->insert([
            'user_id' => $userId,
            'channel' => 'push',
            'title' => $title,
            'message' => $message,
            'data' => json_encode($data),
            'status' => 'sent',
            'created_at' => now(),
        ]);

        // In real implementation, use push notification service like Firebase
        // PushNotification::send($userId, $title, $message, $data);
    }

    /**
     * Get notification templates
     */
    public function getTemplates(): JsonResponse
    {
        $templates = [
            'order_placed' => [
                'title' => 'Siparişiniz Alındı',
                'message' => 'Siparişiniz başarıyla alındı. Sipariş numaranız: {order_number}',
                'channels' => ['database', 'email'],
            ],
            'order_shipped' => [
                'title' => 'Siparişiniz Kargoya Verildi',
                'message' => 'Siparişiniz kargoya verildi. Takip numaranız: {tracking_number}',
                'channels' => ['database', 'email', 'sms'],
            ],
            'order_delivered' => [
                'title' => 'Siparişiniz Teslim Edildi',
                'message' => 'Siparişiniz başarıyla teslim edildi. Değerlendirmenizi bekliyoruz.',
                'channels' => ['database', 'email'],
            ],
            'payment_received' => [
                'title' => 'Ödemeniz Alındı',
                'message' => 'Ödemeniz başarıyla alındı. Siparişiniz işleme alınacak.',
                'channels' => ['database', 'email'],
            ],
            'product_restocked' => [
                'title' => 'Ürün Stokta',
                'message' => 'Takip ettiğiniz ürün stokta: {product_name}',
                'channels' => ['database', 'email'],
            ],
            'price_drop' => [
                'title' => 'Fiyat Düştü',
                'message' => 'Takip ettiğiniz ürünün fiyatı düştü: {product_name}',
                'channels' => ['database', 'email'],
            ],
            'vendor_approved' => [
                'title' => 'Satıcı Onayı',
                'message' => 'Satıcı başvurunuz onaylandı. Artık ürün satabilirsiniz.',
                'channels' => ['database', 'email'],
            ],
            'vendor_rejected' => [
                'title' => 'Satıcı Başvurusu',
                'message' => 'Satıcı başvurunuz reddedildi. Detaylar için iletişime geçin.',
                'channels' => ['database', 'email'],
            ],
        ];

        return response()->json([
            'success' => true,
            'templates' => $templates,
        ]);
    }

    /**
     * Send template notification
     */
    public function sendTemplate(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'template' => 'required|string',
            'variables' => 'nullable|array',
        ]);

        $templates = [
            'order_placed' => [
                'title' => 'Siparişiniz Alındı',
                'message' => 'Siparişiniz başarıyla alındı. Sipariş numaranız: {order_number}',
                'channels' => ['database', 'email'],
            ],
            'order_shipped' => [
                'title' => 'Siparişiniz Kargoya Verildi',
                'message' => 'Siparişiniz kargoya verildi. Takip numaranız: {tracking_number}',
                'channels' => ['database', 'email', 'sms'],
            ],
            'order_delivered' => [
                'title' => 'Siparişiniz Teslim Edildi',
                'message' => 'Siparişiniz başarıyla teslim edildi. Değerlendirmenizi bekliyoruz.',
                'channels' => ['database', 'email'],
            ],
            'payment_received' => [
                'title' => 'Ödemeniz Alındı',
                'message' => 'Ödemeniz başarıyla alındı. Siparişiniz işleme alınacak.',
                'channels' => ['database', 'email'],
            ],
            'product_restocked' => [
                'title' => 'Ürün Stokta',
                'message' => 'Takip ettiğiniz ürün stokta: {product_name}',
                'channels' => ['database', 'email'],
            ],
            'price_drop' => [
                'title' => 'Fiyat Düştü',
                'message' => 'Takip ettiğiniz ürünün fiyatı düştü: {product_name}',
                'channels' => ['database', 'email'],
            ],
            'vendor_approved' => [
                'title' => 'Satıcı Onayı',
                'message' => 'Satıcı başvurunuz onaylandı. Artık ürün satabilirsiniz.',
                'channels' => ['database', 'email'],
            ],
            'vendor_rejected' => [
                'title' => 'Satıcı Başvurusu',
                'message' => 'Satıcı başvurunuz reddedildi. Detaylar için iletişime geçin.',
                'channels' => ['database', 'email'],
            ],
        ];

        if (!isset($templates[$request->template])) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz şablon.',
            ], 400);
        }

        $template = $templates[$request->template];
        $variables = $request->variables ?? [];

        // Replace variables in title and message
        $title = $this->replaceVariables($template['title'], $variables);
        $message = $this->replaceVariables($template['message'], $variables);

        // Send notification
        return $this->send(new Request([
            'user_id' => $request->user_id,
            'type' => $request->template,
            'title' => $title,
            'message' => $message,
            'data' => $variables,
            'channels' => $template['channels'],
        ]));
    }

    /**
     * Replace variables in text
     */
    private function replaceVariables(string $text, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $text = str_replace('{' . $key . '}', $value, $text);
        }
        return $text;
    }

    /**
     * Get notification preferences
     */
    public function getPreferences(): JsonResponse
    {
        $userId = Auth::id();
        
        $preferences = DB::table('notification_preferences')
            ->where('user_id', $userId)
            ->first();

        if (!$preferences) {
            // Create default preferences
            $preferences = [
                'user_id' => $userId,
                'email_notifications' => true,
                'sms_notifications' => false,
                'push_notifications' => true,
                'order_notifications' => true,
                'product_notifications' => true,
                'marketing_notifications' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('notification_preferences')->insert($preferences);
        }

        return response()->json([
            'success' => true,
            'preferences' => $preferences,
        ]);
    }

    /**
     * Update notification preferences
     */
    public function updatePreferences(Request $request): JsonResponse
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'order_notifications' => 'boolean',
            'product_notifications' => 'boolean',
            'marketing_notifications' => 'boolean',
        ]);

        $userId = Auth::id();

        $preferences = [
            'email_notifications' => $request->email_notifications ?? true,
            'sms_notifications' => $request->sms_notifications ?? false,
            'push_notifications' => $request->push_notifications ?? true,
            'order_notifications' => $request->order_notifications ?? true,
            'product_notifications' => $request->product_notifications ?? true,
            'marketing_notifications' => $request->marketing_notifications ?? false,
            'updated_at' => now(),
        ];

        $existing = DB::table('notification_preferences')->where('user_id', $userId)->first();

        if ($existing) {
            DB::table('notification_preferences')
                ->where('user_id', $userId)
                ->update($preferences);
        } else {
            $preferences['user_id'] = $userId;
            $preferences['created_at'] = now();
            DB::table('notification_preferences')->insert($preferences);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bildirim tercihleri güncellendi.',
        ]);
    }

    /**
     * Get notification statistics
     */
    public function getStatistics(): JsonResponse
    {
        $userId = Auth::id();
        
        $stats = [
            'total_notifications' => DB::table('notifications')->where('user_id', $userId)->count(),
            'unread_notifications' => DB::table('notifications')->where('user_id', $userId)->where('is_read', false)->count(),
            'notifications_by_type' => DB::table('notifications')
                ->where('user_id', $userId)
                ->select('type', DB::raw('COUNT(*) as count'))
                ->groupBy('type')
                ->get(),
            'notifications_by_channel' => DB::table('notification_logs')
                ->where('user_id', $userId)
                ->select('channel', DB::raw('COUNT(*) as count'))
                ->groupBy('channel')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats,
        ]);
    }
}
