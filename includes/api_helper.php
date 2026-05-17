<?php
/**
 * HomeMade Foods — PHP API Helper
 * Place this file in: /includes/api_helper.php
 */

define('API_BASE', 'http://localhost:5000/api');

class ApiHelper {
    private string $baseUrl;
    private ?string $token;

    public function __construct() {
        $this->baseUrl = API_BASE;
        $this->token   = null;
    }

    public function setToken(string $token): void {
        $this->token = $token;
    }

    private function request(string $method, string $endpoint, array $body = []): array {
        $url     = $this->baseUrl . $endpoint;
        $headers = ['Content-Type: application/json', 'Accept: application/json'];

        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['success' => false, 'message' => 'API connection failed: ' . $curlError, 'httpCode' => 0];
        }

        $data = json_decode($response, true);
        if ($data === null) {
            return ['success' => false, 'message' => 'Invalid JSON response', 'httpCode' => $httpCode];
        }

        $data['httpCode'] = $httpCode;
        return $data;
    }

    public function get(string $endpoint): array    { return $this->request('GET',    $endpoint); }
    public function post(string $endpoint, array $body = []): array { return $this->request('POST', $endpoint, $body); }
    public function put(string $endpoint,  array $body = []): array { return $this->request('PUT',  $endpoint, $body); }
    public function delete(string $endpoint): array { return $this->request('DELETE', $endpoint); }
}

// ── Session helpers ────────────────────────────────────────────────────────────

function isLoggedIn(): bool {
    return isset($_SESSION['token'], $_SESSION['user']);
}

function getUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function getToken(): ?string {
    return $_SESSION['token'] ?? null;
}

function requireLogin(string $redirect = '/login.php'): void {
    if (!isLoggedIn()) {
        $base = str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2);
        header('Location: ' . $base . ltrim($redirect, '/'));
        exit;
    }
}

function requireRole(string $role, string $redirect = '/index.php'): void {
    requireLogin();
    $user = getUser();
    if (($user['role'] ?? '') !== $role) {
        $base = str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2);
        header('Location: ' . $base . ltrim($redirect, '/'));
        exit;
    }
}

function apiWithAuth(): ApiHelper {
    $api = new ApiHelper();
    if (isLoggedIn()) {
        $api->setToken(getToken());
    }
    return $api;
}

function formatPrice(float $amount): string {
    return 'LKR ' . number_format($amount, 2);
}

function timeAgo(string $datetime): string {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60) . ' mins ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hours ago';
    return floor($diff / 86400) . ' days ago';
}

function statusBadge(string $status): string {
    $map = [
        'pending'          => 'warning',
        'confirmed'        => 'info',
        'preparing'        => 'primary',
        'out_for_delivery' => 'secondary',
        'delivered'        => 'success',
        'cancelled'        => 'danger',
    ];
    $color = $map[$status] ?? 'secondary';
    $label = ucwords(str_replace('_', ' ', $status));
    return "<span class='badge bg-{$color}'>{$label}</span>";
}