<?php
/**
 * Fetches the supplier list from System 2's microservice API.
 * This is the "dropdown pulls data from the Microservice API" requirement.
 */
function fetch_suppliers_from_api() {
    // Inside the Docker network, System 2 is reachable at nginx:81.
    // We try the internal container hostname first, then fall back to localhost
    // (useful when testing outside Docker).
    $urls = [
        'http://nginx:81/api/suppliers.php',
        'http://localhost:81/api/suppliers.php',
    ];

    foreach ($urls as $url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response !== false && $httpCode === 200) {
            $json = json_decode($response, true);
            if (!empty($json['success'])) {
                return $json['data'];
            }
        }
    }

    // API unreachable — return empty list rather than crashing the form.
    return [];
}
