<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Communication Integration Controller - SMS/Email Entegrasyonu
 * 
 * Features:
 * - Netgsm SMS integration
 * - İletimerkezi SMS integration
 * - SendGrid Email integration
 * - Mailgun Email integration
 * - Template management
 * - Bulk messaging
 */
class CommunicationIntegrationController extends Controller
{
    /**
     * Get available communication providers
     */
    public function getProviders(): JsonResponse
    {
        $providers = [
            'sms' => [
                'netgsm' => [
                    'name' => 'Netgsm',
                    'code' => 'netgsm',
                    'logo' => '/images/communication/netgsm.png',
                    'features' => ['sms', 'bulk_sms', 'unicode_sms'],
                    'pricing' => '0.05 TRY per SMS',
                    'coverage' => 'Turkey',
                ],
                'iletimerkezi' => [
                    'name' => 'İletimerkezi',
                    'code' => 'iletimerkezi',
                    'logo' => '/images/communication/iletimerkezi.png',
                    'features' => ['sms', 'bulk_sms', 'unicode_sms', 'voice_sms'],
                    'pricing' => '0.06 TRY per SMS',
                    'coverage' => 'Turkey',
                ],
            ],
            'email' => [
                'sendgrid' => [
                    'name' => 'SendGrid',
                    'code' => 'sendgrid',
                    'logo' => '/images/communication/sendgrid.png',
                    'features' => ['email', 'bulk_email', 'templates', 'analytics'],
                    'pricing' => 'Free tier: 100 emails/day',
                    'coverage' => 'Global',
                ],
                'mailgun' => [
                    'name' => 'Mailgun',
                    'code' => 'mailgun',
                    'logo' => '/images/communication/mailgun.png',
                    'features' => ['email', 'bulk_email', 'templates', 'analytics'],
                    'pricing' => 'Free tier: 5,000 emails/month',
                    'coverage' => 'Global',
                ],
            ],
        ];

        return response()->json([
            'success' => true,
            'providers' => $providers,
        ]);
    }

    /**
     * Send SMS
     */
    public function sendSms(Request $request): JsonResponse
    {
        $request->validate([
            'provider' => 'required|in:netgsm,iletimerkezi',
            'phone_numbers' => 'required|array',
            'phone_numbers.*' => 'required|string|regex:/^[0-9]{10,15}$/',
            'message' => 'required|string|max:160',
            'unicode' => 'boolean',
            'template_id' => 'nullable|exists:communication_templates,id',
        ]);

        try {
            $smsData = [
                'provider' => $request->provider,
                'phone_numbers' => $request->phone_numbers,
                'message' => $request->message,
                'unicode' => $request->unicode ?? false,
                'template_id' => $request->template_id,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $smsId = DB::table('sms_messages')->insertGetId($smsData);

            // Send SMS with provider
            $providerResponse = $this->sendSmsWithProvider($request->provider, $request->all());

            if ($providerResponse['success']) {
                // Update SMS record
                DB::table('sms_messages')
                    ->where('id', $smsId)
                    ->update([
                        'status' => 'sent',
                        'provider_message_id' => $providerResponse['message_id'],
                        'sent_at' => now(),
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'SMS başarıyla gönderildi.',
                    'data' => [
                        'sms_id' => $smsId,
                        'provider_message_id' => $providerResponse['message_id'],
                        'sent_count' => count($request->phone_numbers),
                    ],
                ]);
            } else {
                // Update SMS record
                DB::table('sms_messages')
                    ->where('id', $smsId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $providerResponse['message'],
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'SMS gönderilemedi: ' . $providerResponse['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('SMS sending error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'SMS gönderilirken hata oluştu.',
            ], 500);
        }
    }

    /**
     * Send SMS with specific provider
     */
    private function sendSmsWithProvider(string $provider, array $data): array
    {
        switch ($provider) {
            case 'netgsm':
                return $this->sendNetgsmSms($data);
            case 'iletimerkezi':
                return $this->sendIletimerkeziSms($data);
            default:
                return [
                    'success' => false,
                    'message' => 'Desteklenmeyen SMS sağlayıcısı.',
                ];
        }
    }

    /**
     * Send Netgsm SMS
     */
    private function sendNetgsmSms(array $data): array
    {
        try {
            $username = config('communication.netgsm.username');
            $password = config('communication.netgsm.password');
            $apiUrl = config('communication.netgsm.api_url');

            $payload = [
                'usercode' => $username,
                'password' => $password,
                'gsmno' => implode(',', $data['phone_numbers']),
                'message' => $data['message'],
                'msgheader' => config('communication.netgsm.sender_name'),
                'filter' => $data['unicode'] ? '1' : '0',
            ];

            // Simulate API call
            $response = $this->simulateSmsApiCall('netgsm', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'message_id' => $response['message_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Netgsm API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send İletimerkezi SMS
     */
    private function sendIletimerkeziSms(array $data): array
    {
        try {
            $username = config('communication.iletimerkezi.username');
            $password = config('communication.iletimerkezi.password');
            $apiUrl = config('communication.iletimerkezi.api_url');

            $payload = [
                'username' => $username,
                'password' => $password,
                'receipents' => implode(',', $data['phone_numbers']),
                'message' => $data['message'],
                'originator' => config('communication.iletimerkezi.sender_name'),
                'unicode' => $data['unicode'] ? '1' : '0',
            ];

            // Simulate API call
            $response = $this->simulateSmsApiCall('iletimerkezi', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'message_id' => $response['message_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'İletimerkezi API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send Email
     */
    public function sendEmail(Request $request): JsonResponse
    {
        $request->validate([
            'provider' => 'required|in:sendgrid,mailgun',
            'to' => 'required|array',
            'to.*' => 'required|email',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'template_id' => 'nullable|exists:communication_templates,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB max
        ]);

        try {
            $emailData = [
                'provider' => $request->provider,
                'to' => $request->to,
                'subject' => $request->subject,
                'content' => $request->content,
                'template_id' => $request->template_id,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $emailId = DB::table('email_messages')->insertGetId($emailData);

            // Send email with provider
            $providerResponse = $this->sendEmailWithProvider($request->provider, $request->all());

            if ($providerResponse['success']) {
                // Update email record
                DB::table('email_messages')
                    ->where('id', $emailId)
                    ->update([
                        'status' => 'sent',
                        'provider_message_id' => $providerResponse['message_id'],
                        'sent_at' => now(),
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'E-posta başarıyla gönderildi.',
                    'data' => [
                        'email_id' => $emailId,
                        'provider_message_id' => $providerResponse['message_id'],
                        'sent_count' => count($request->to),
                    ],
                ]);
            } else {
                // Update email record
                DB::table('email_messages')
                    ->where('id', $emailId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $providerResponse['message'],
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'E-posta gönderilemedi: ' . $providerResponse['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Email sending error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'E-posta gönderilirken hata oluştu.',
            ], 500);
        }
    }

    /**
     * Send email with specific provider
     */
    private function sendEmailWithProvider(string $provider, array $data): array
    {
        switch ($provider) {
            case 'sendgrid':
                return $this->sendSendgridEmail($data);
            case 'mailgun':
                return $this->sendMailgunEmail($data);
            default:
                return [
                    'success' => false,
                    'message' => 'Desteklenmeyen e-posta sağlayıcısı.',
                ];
        }
    }

    /**
     * Send SendGrid email
     */
    private function sendSendgridEmail(array $data): array
    {
        try {
            $apiKey = config('communication.sendgrid.api_key');
            $apiUrl = config('communication.sendgrid.api_url');

            $payload = [
                'personalizations' => [
                    [
                        'to' => array_map(function($email) {
                            return ['email' => $email];
                        }, $data['to']),
                    ],
                ],
                'from' => [
                    'email' => config('communication.sendgrid.from_email'),
                    'name' => config('communication.sendgrid.from_name'),
                ],
                'subject' => $data['subject'],
                'content' => [
                    [
                        'type' => 'text/html',
                        'value' => $data['content'],
                    ],
                ],
            ];

            // Add template if specified
            if (isset($data['template_id'])) {
                $payload['template_id'] = $data['template_id'];
            }

            // Simulate API call
            $response = $this->simulateEmailApiCall('sendgrid', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'message_id' => $response['message_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'SendGrid API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send Mailgun email
     */
    private function sendMailgunEmail(array $data): array
    {
        try {
            $apiKey = config('communication.mailgun.api_key');
            $domain = config('communication.mailgun.domain');
            $apiUrl = config('communication.mailgun.api_url');

            $payload = [
                'from' => config('communication.mailgun.from_email'),
                'to' => implode(',', $data['to']),
                'subject' => $data['subject'],
                'html' => $data['content'],
            ];

            // Add template if specified
            if (isset($data['template_id'])) {
                $payload['template'] = $data['template_id'];
            }

            // Simulate API call
            $response = $this->simulateEmailApiCall('mailgun', $payload);

            if ($response['success']) {
                return [
                    'success' => true,
                    'message_id' => $response['message_id'],
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $response['message'],
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Mailgun API hatası: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Create communication template
     */
    public function createTemplate(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:sms,email',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'variables' => 'nullable|array',
            'variables.*' => 'string',
        ]);

        try {
            $templateData = [
                'name' => $request->name,
                'type' => $request->type,
                'subject' => $request->subject,
                'content' => $request->content,
                'variables' => json_encode($request->variables ?? []),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $templateId = DB::table('communication_templates')->insertGetId($templateData);

            return response()->json([
                'success' => true,
                'message' => 'Şablon başarıyla oluşturuldu.',
                'template_id' => $templateId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Şablon oluşturulurken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get communication templates
     */
    public function getTemplates(Request $request): JsonResponse
    {
        $query = DB::table('communication_templates');

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        $templates = $query->orderBy('created_at', 'desc')
                          ->paginate(20);

        return response()->json([
            'success' => true,
            'templates' => $templates->items(),
            'pagination' => [
                'current_page' => $templates->currentPage(),
                'last_page' => $templates->lastPage(),
                'per_page' => $templates->perPage(),
                'total' => $templates->total(),
            ],
        ]);
    }

    /**
     * Send bulk SMS
     */
    public function sendBulkSms(Request $request): JsonResponse
    {
        $request->validate([
            'provider' => 'required|in:netgsm,iletimerkezi',
            'recipients' => 'required|array',
            'recipients.*.phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            'recipients.*.name' => 'nullable|string',
            'message' => 'required|string|max:160',
            'template_id' => 'nullable|exists:communication_templates,id',
        ]);

        try {
            $bulkSmsData = [
                'provider' => $request->provider,
                'recipient_count' => count($request->recipients),
                'message' => $request->message,
                'template_id' => $request->template_id,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $bulkSmsId = DB::table('bulk_sms_messages')->insertGetId($bulkSmsData);

            // Store individual SMS records
            $smsRecords = [];
            foreach ($request->recipients as $recipient) {
                $smsRecords[] = [
                    'bulk_sms_id' => $bulkSmsId,
                    'phone_number' => $recipient['phone'],
                    'name' => $recipient['name'] ?? null,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('sms_recipients')->insert($smsRecords);

            // Send bulk SMS
            $providerResponse = $this->sendBulkSmsWithProvider($request->provider, $request->all());

            if ($providerResponse['success']) {
                // Update bulk SMS record
                DB::table('bulk_sms_messages')
                    ->where('id', $bulkSmsId)
                    ->update([
                        'status' => 'sent',
                        'provider_bulk_id' => $providerResponse['bulk_id'],
                        'sent_at' => now(),
                        'updated_at' => now(),
                    ]);

                // Update individual SMS records
                DB::table('sms_recipients')
                    ->where('bulk_sms_id', $bulkSmsId)
                    ->update([
                        'status' => 'sent',
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Toplu SMS başarıyla gönderildi.',
                    'bulk_sms_id' => $bulkSmsId,
                    'sent_count' => count($request->recipients),
                ]);
            } else {
                // Update bulk SMS record
                DB::table('bulk_sms_messages')
                    ->where('id', $bulkSmsId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $providerResponse['message'],
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Toplu SMS gönderilemedi: ' . $providerResponse['message'],
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Bulk SMS sending error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Toplu SMS gönderilirken hata oluştu.',
            ], 500);
        }
    }

    /**
     * Send bulk SMS with provider
     */
    private function sendBulkSmsWithProvider(string $provider, array $data): array
    {
        // Simulate bulk SMS sending
        $response = $this->simulateBulkSmsApiCall($provider, $data);

        if ($response['success']) {
            return [
                'success' => true,
                'bulk_id' => $response['bulk_id'],
            ];
        } else {
            return [
                'success' => false,
                'message' => $response['message'],
            ];
        }
    }

    /**
     * Get communication statistics
     */
    public function getStatistics(): JsonResponse
    {
        $statistics = [
            'sms' => [
                'total_sent' => DB::table('sms_messages')->count(),
                'successful' => DB::table('sms_messages')->where('status', 'sent')->count(),
                'failed' => DB::table('sms_messages')->where('status', 'failed')->count(),
                'pending' => DB::table('sms_messages')->where('status', 'pending')->count(),
            ],
            'email' => [
                'total_sent' => DB::table('email_messages')->count(),
                'successful' => DB::table('email_messages')->where('status', 'sent')->count(),
                'failed' => DB::table('email_messages')->where('status', 'failed')->count(),
                'pending' => DB::table('email_messages')->where('status', 'pending')->count(),
            ],
            'providers' => [
                'sms' => DB::table('sms_messages')
                    ->select('provider', DB::raw('COUNT(*) as count'))
                    ->groupBy('provider')
                    ->get(),
                'email' => DB::table('email_messages')
                    ->select('provider', DB::raw('COUNT(*) as count'))
                    ->groupBy('provider')
                    ->get(),
            ],
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Simulate SMS API call
     */
    private function simulateSmsApiCall(string $provider, array $payload): array
    {
        // Simulate API response
        usleep(500000); // 0.5 seconds delay

        // 95% success rate
        if (rand(1, 100) <= 95) {
            return [
                'success' => true,
                'message_id' => $provider . '_' . time() . '_' . rand(1000, 9999),
            ];
        } else {
            return [
                'success' => false,
                'message' => 'SMS gönderilemedi',
            ];
        }
    }

    /**
     * Simulate email API call
     */
    private function simulateEmailApiCall(string $provider, array $payload): array
    {
        // Simulate API response
        usleep(300000); // 0.3 seconds delay

        // 98% success rate
        if (rand(1, 100) <= 98) {
            return [
                'success' => true,
                'message_id' => $provider . '_' . time() . '_' . rand(1000, 9999),
            ];
        } else {
            return [
                'success' => false,
                'message' => 'E-posta gönderilemedi',
            ];
        }
    }

    /**
     * Simulate bulk SMS API call
     */
    private function simulateBulkSmsApiCall(string $provider, array $data): array
    {
        // Simulate API response
        usleep(1000000); // 1 second delay

        // 90% success rate
        if (rand(1, 100) <= 90) {
            return [
                'success' => true,
                'bulk_id' => 'BULK_' . $provider . '_' . time() . '_' . rand(1000, 9999),
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Toplu SMS gönderilemedi',
            ];
        }
    }
}
