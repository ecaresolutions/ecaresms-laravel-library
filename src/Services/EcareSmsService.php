<?php

namespace EcareSms\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EcareSmsService
{
    protected string $apiToken;
    protected string $defaultSenderId;
    protected string $baseUrlV3;
    protected string $baseUrlHttp;
    protected int $timeout;

    public function __construct()
    {
        $this->apiToken = config('ecaresms.api_token');
        $this->defaultSenderId = config('ecaresms.default_sender_id', 'YourApp');
        $this->baseUrlV3 = config('ecaresms.base_url_v3');
        $this->baseUrlHttp = config('ecaresms.base_url_http');
        $this->timeout = config('ecaresms.timeout', 30);
    }

    /**
     * Send SMS to single or multiple recipients (REST API v3)
     */
    public function sendSms(string $recipient, ?string $senderID = null, string $message, array $options = []): array
    {
        if (empty($recipient)) {
            return $this->errorResponse('Recipient is required');
        }
        if (empty($message)) {
            return $this->errorResponse('Message is required');
        }

        $senderID = $senderID ?: $this->defaultSenderId;

        $payload = [
            'recipient' => $recipient,
            'sender_id' => $senderID,
            'type' => 'plain',
            'message' => $message,
        ];

        if (isset($options['schedule_time'])) {
            $payload['schedule_time'] = $options['schedule_time'];
        }
        if (isset($options['dlt_template_id'])) {
            $payload['dlt_template_id'] = $options['dlt_template_id'];
        }

        return $this->makeRequest('POST', '/sms/send', $payload);
    }

    /**
     * Send SMS Campaign (REST API v3)
     */
    public function sendCampaign(string $contactListID, ?string $senderID = null, string $message, array $options = []): array
    {
        if (empty($contactListID)) {
            return $this->errorResponse('Contact list ID is required');
        }
        if (empty($message)) {
            return $this->errorResponse('Message is required');
        }

        $senderID = $senderID ?: $this->defaultSenderId;

        $payload = [
            'contact_list_id' => $contactListID,
            'sender_id' => $senderID,
            'type' => 'plain',
            'message' => $message,
        ];

        if (isset($options['schedule_time'])) {
            $payload['schedule_time'] = $options['schedule_time'];
        }
        if (isset($options['dlt_template_id'])) {
            $payload['dlt_template_id'] = $options['dlt_template_id'];
        }

        return $this->makeRequest('POST', '/sms/campaign', $payload);
    }

    /**
     * Get SMS details by UID (REST API v3)
     */
    public function getSms(string $uid): array
    {
        if (empty($uid)) {
            return $this->errorResponse('Message ID is required');
        }
        return $this->makeRequest('GET', "/sms/{$uid}");
    }

    /**
     * Get all SMS messages (REST API v3)
     */
    public function getAllMessages(): array
    {
        return $this->makeRequest('GET', '/sms');
    }

    /**
     * Get Campaign details by UID (REST API v3)
     */
    public function getCampaign(string $uid): array
    {
        if (empty($uid)) {
            return $this->errorResponse('Campaign ID is required');
        }
        return $this->makeRequest('GET', "/campaign/{$uid}/view");
    }

    /**
     * Send SMS using HTTP API
     */
    public function sendSmsHttp(string $recipient, ?string $senderID = null, string $message, array $options = []): array
    {
        if (empty($recipient)) {
            return $this->errorResponse('Recipient is required');
        }
        if (empty($message)) {
            return $this->errorResponse('Message is required');
        }

        $senderID = $senderID ?: $this->defaultSenderId;

        $payload = [
            'api_token' => $this->apiToken,
            'recipient' => $recipient,
            'sender_id' => $senderID,
            'type' => 'plain',
            'message' => $message,
        ];

        if (isset($options['schedule_time'])) {
            $payload['schedule_time'] = $options['schedule_time'];
        }
        if (isset($options['dlt_template_id'])) {
            $payload['dlt_template_id'] = $options['dlt_template_id'];
        }

        return $this->makeHttpRequest('POST', '/sms/send', $payload);
    }

    /**
     * Get SMS using HTTP API
     */
    public function getSmsHttp(string $uid): array
    {
        if (empty($uid)) {
            return $this->errorResponse('Message ID is required');
        }

        $payload = ['api_token' => $this->apiToken];
        return $this->makeHttpRequest('GET', "/sms/{$uid}", $payload);
    }

    /**
     * Get all SMS messages using HTTP API
     */
    public function getAllMessagesHttp(): array
    {
        $payload = ['api_token' => $this->apiToken];
        return $this->makeHttpRequest('GET', '/sms', $payload);
    }

    /**
     * Make HTTP request to REST API v3
     */
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrlV3 . $endpoint;

            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->{strtolower($method)}($url, $data);

            if ($response->failed()) {
                Log::error('Ecare SMS v3 API Error', ['status' => $response->status(), 'body' => $response->body()]);
                return $this->errorResponse($response->json()['message'] ?? 'API request failed');
            }

            $result = $response->json();
            Log::info('Ecare SMS v3 API Success', $result);
            return $result;
        } catch (\Exception $e) {
            Log::error('Ecare SMS v3 Exception: ' . $e->getMessage());
            return $this->errorResponse('Network error: ' . $e->getMessage());
        }
    }

    /**
     * Make HTTP request to HTTP API
     */
    protected function makeHttpRequest(string $method, string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrlHttp . $endpoint;

            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->{strtolower($method)}($url, $data);

            if ($response->failed()) {
                Log::error('Ecare SMS HTTP API Error', ['status' => $response->status(), 'body' => $response->body()]);
                return $this->errorResponse($response->json()['message'] ?? 'API request failed');
            }

            $result = $response->json();
            Log::info('Ecare SMS HTTP API Success', $result);
            return $result;
        } catch (\Exception $e) {
            Log::error('Ecare SMS HTTP Exception: ' . $e->getMessage());
            return $this->errorResponse('Network error: ' . $e->getMessage());
        }
    }

    /**
     * Return error response
     */
    protected function errorResponse(string $message): array
    {
        return [
            'status' => 'error',
            'message' => $message,
        ];
    }

    /**
     * Check if API token is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiToken);
    }

    /**
     * Get the current API token (masked for security)
     */
    public function getApiTokenMasked(): string
    {
        $token = $this->apiToken;
        if (strlen($token) > 10) {
            return substr($token, 0, 5) . '...' . substr($token, -5);
        }
        return '***';
    }
}
