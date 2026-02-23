<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class OneSignal_Helper
{
    protected $appId;
    protected $restApiKey;
    protected $apiUrl = 'https://onesignal.com/api/v1';

    public function __construct()
    {
        $this->appId = config('onesignal.app_id');
        $this->restApiKey = config('onesignal.rest_api_key');
    }

    /**
     * Send notification to specific users by role
     * 
     * @param string $role - Role to send notification
     * @param string $title - Notification title
     * @param string $message - Notification message
     * @param array $data - Additional data to send
     * @return array
     */

    public function sendNotificationByRole($role, $title, $message, $data = [])
    {
        try {
            if (!$this->appId || !$this->restApiKey) {
                return [
                    'success' => false,
                    'error' => 'OneSignal credentials not configured'
                ];
            }

            $payload = [
                'app_id' => $this->appId,
                'headings' => ['en' => $title],
                'contents' => ['en' => $message],
                'filters' => [
                    ['field' => 'tag', 'key' => 'role', 'relation' => '=', 'value' => $role]
                ]
            ];

            if (!empty($data)) {
                $payload['data'] = $data;
            }

            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->restApiKey,
                'Content-Type' => 'application/json'
            ])->post($this->apiUrl . '/notifications', $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            } else {
                logger()->error('OneSignal notification failed', [
                    'role' => $role,
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);
                return [
                    'success' => false,
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            logger()->error('OneSignal exception', [
                'message' => $e->getMessage(),
                'role' => $role
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send notification berdasarkan role dengan operator
     * 
     * @param string $role - Role target
     * @param string $operator - Operator ('=' atau '!=')
     * @param string $title - Notification title
     * @param string $message - Notification message
     * @param array $data - Additional data
     * @return array
     */
    public function sendNotificationByRoleOperator($role, $operator, $title, $message, $data = [])
    {
        try {
            if (!$this->appId || !$this->restApiKey) {
                return [
                    'success' => false,
                    'error' => 'OneSignal credentials not configured'
                ];
            }

            $payload = [
                'app_id' => $this->appId,
                'headings' => ['en' => $title],
                'contents' => ['en' => $message],
                'filters' => [
                    ['field' => 'tag', 'key' => 'role', 'relation' => $operator, 'value' => $role]
                ]
            ];

            if (!empty($data)) {
                $payload['data'] = $data;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $this->restApiKey,
                'Content-Type' => 'application/json'
            ])->post($this->apiUrl . '/notifications', $payload);

            if ($response->successful()) {
                logger()->info('OneSignal notification sent', [
                    'role' => $role,
                    'operator' => $operator,
                    'title' => $title,
                    'recipients' => $response->json()['recipients'] ?? 0
                ]);

                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            } else {
                logger()->error('OneSignal notification failed', [
                    'role' => $role,
                    'operator' => $operator,
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);
                return [
                    'success' => false,
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            logger()->error('OneSignal exception', [
                'message' => $e->getMessage(),
                'role' => $role,
                'operator' => $operator
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send notification to specific user IDs
     * 
     * @param array $userIds - Array of OneSignal player IDs
     * @param string $title - Notification title
     * @param string $message - Notification message
     * @param array $data - Additional data to send
     * @return array
     */
    public function sendNotificationByUserIds($userIds, $title, $message, $data = [])
    {
        try {
            if (!$this->appId || !$this->restApiKey) {
                return [
                    'success' => false,
                    'error' => 'OneSignal credentials not configured'
                ];
            }

            $payload = [
                'app_id' => $this->appId,
                'headings' => ['en' => $title],
                'contents' => ['en' => $message],
                'include_player_ids' => $userIds
            ];

            if (!empty($data)) {
                $payload['data'] = $data;
            }

            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->restApiKey,
                'Content-Type' => 'application/json'
            ])->post($this->apiUrl . '/notifications', $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            } else {
                logger()->error('OneSignal notification failed', [
                    'user_ids_count' => count($userIds),
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);
                return [
                    'success' => false,
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            logger()->error('OneSignal exception', [
                'message' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send notification to all subscribed users
     * 
     * @param string $title - Notification title
     * @param string $message - Notification message
     * @param array $data - Additional data to send
     * @return array
     */
    public function sendNotificationToAll($title, $message, $data = [])
    {
        try {
            if (!$this->appId || !$this->restApiKey) {
                return [
                    'success' => false,
                    'error' => 'OneSignal credentials not configured'
                ];
            }

            $payload = [
                'app_id' => $this->appId,
                'headings' => ['en' => $title],
                'contents' => ['en' => $message],
                'included_segments' => ['Total Subscriptions'],
                'chrome_web_icon' => 'https://via.placeholder.com/192x192.png?text=MSJ', // Optional: icon
                'chrome_web_badge' => 'https://via.placeholder.com/96x96.png?text=M', // Optional: badge
            ];

            if (!empty($data)) {
                $payload['data'] = $data;
            }

            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->restApiKey,
                'Content-Type' => 'application/json'
            ])->post($this->apiUrl . '/notifications', $payload);

            if ($response->successful()) {
                $responseData = $response->json();

                // Log success dengan info lengkap
                logger()->info('OneSignal notification sent', [
                    'title' => $title,
                    'message' => substr($message, 0, 100),
                    'recipients' => $responseData['recipients'] ?? 0,
                    'notification_id' => $responseData['id'] ?? null
                ]);

                return [
                    'success' => true,
                    'data' => $responseData
                ];
            } else {
                logger()->error('OneSignal notification failed', [
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);
                return [
                    'success' => false,
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            logger()->error('OneSignal exception', [
                'message' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Fetch all subscribed players
     * 
     * @return array
     */
    public function getSubscribedPlayers()
    {
        try {
            if (!$this->appId || !$this->restApiKey) {
                return [
                    'success' => false,
                    'error' => 'OneSignal credentials not configured'
                ];
            }

            $response = Http::withHeaders([
                'Authorization' => 'key ' . $this->restApiKey,
            ])->get($this->apiUrl . '/players', [
                'app_id' => $this->appId,
                'limit' => 300
            ]);

            if ($response->successful()) {
                $players = $response->json()['players'] ?? [];

                // Filter valid player IDs
                $validPlayers = collect($players)
                    ->filter(function ($player) {
                        return isset($player['id']) && !empty($player['id']);
                    })
                    ->values()
                    ->toArray();

                return [
                    'success' => true,
                    'data' => $validPlayers
                ];
            } else {
                logger()->error('Failed to fetch OneSignal players', [
                    'status' => $response->status(),
                    'error' => $response->body()
                ]);
                return [
                    'success' => false,
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            logger()->error('OneSignal exception', [
                'message' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
