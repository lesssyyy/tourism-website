<?php
require_once 'config.php';

class ApiClient {
    private static function getToken() {
        return $_SESSION['auth_token'] ?? null;
    }

    private static function request($method, $endpoint, $data = null) {
        $url = API_BASE_URL . $endpoint;
        $ch  = curl_init($url);

        $headers = ['Content-Type: application/json', 'Accept: application/json'];
        $token   = self::getToken();
        if ($token) $headers[] = 'Authorization: Bearer ' . $token;

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST,  $method);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER,     $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT,        API_TIMEOUT);

        if ($data !== null)
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($response, true);
        if ($httpCode >= 400)
            throw new Exception($decoded['error'] ?? 'API Error ' . $httpCode);

        return $decoded;
    }

    public static function get($endpoint)            { return self::request('GET',    $endpoint); }
    public static function post($endpoint, $data)    { return self::request('POST',   $endpoint, $data); }
    public static function put($endpoint, $data)     { return self::request('PUT',    $endpoint, $data); }
    public static function delete($endpoint)         { return self::request('DELETE', $endpoint); }
}