<?php
/**
 * HomeMade Foods - PHP API Helper
 * Drop this in your /includes/ folder.
 * Use it in any PHP page to talk to the Node.js backend.
 *
 * Usage:
 *   $api = new ApiHelper();
 *
 *   // Public request (no auth)
 *   $products = $api->get('/products?page=1&limit=12');
 *
 *   // Authenticated request (token stored in session)
 *   $api->setToken($_SESSION['token']);
 *   $cart = $api->get('/cart');
 *
 *   // POST with body
 *   $result = $api->post('/auth/login', ['email'=>'x@x.com','password'=>'pass']);
 */

class ApiHelper {
    private string $baseUrl;
    private ?string $token;

    public function __construct() {
        $this->baseUrl = 'http://localhost:5000/api';   // change if backend is on a different host/port
        $this->token   = null;
    }

    public function setToken(string $token): void {
        $this->token = $token;
    }

    private function request(string $method, string $endpoint, array $body = []): array {
        $url = $this->baseUrl . $endpoint;

        $headers = ['Content-Type: application/json'];
        if ($this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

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
        curl_close($ch);

        if ($response === false) {
            return ['success' => false, 'message' => 'API connection failed.'];
        }

        $data = json_decode($response, true);
        return $data ?? ['success' => false, 'message' => 'Invalid API response.'];
    }

    public function get(string $endpoint): array {
        return $this->request('GET', $endpoint);
    }

    public function post(string $endpoint, array $body = []): array {
        return $this->request('POST', $endpoint, $body);
    }

    public function put(string $endpoint, array $body = []): array {
        return $this->request('PUT', $endpoint, $body);
    }

    public function delete(string $endpoint): array {
        return $this->request('DELETE', $endpoint);
    }
}

// ─── Session helpers ───────────────────────────────────────────────────────────

function getLoggedInUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return isset($_SESSION['token']) && isset($_SESSION['user']);
}

function requireLogin(string $redirect = '/login.php'): void {
    if (!isLoggedIn()) {
        header('Location: ' . $redirect);
        exit;
    }
}

function requireRole(string $role, string $redirect = '/index.php'): void {
    requireLogin();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: ' . $redirect);
        exit;
    }
}