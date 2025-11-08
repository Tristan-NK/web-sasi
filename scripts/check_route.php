<?php
$url = 'http://127.0.0.1:8000/admin/formations/inscriptions';
$options = [
    'http' => [
        'method' => 'GET',
        'ignore_errors' => true,
        'follow_location' => false,
    ],
];
$context = stream_context_create($options);
$headers = @get_headers($url, 1, $context);
if ($headers === false) {
    echo "NO_RESPONSE\n";
    exit(1);
}
// Print status line if present
if (isset($headers[0])) {
    echo $headers[0] . "\n";
}
// Print Location header if set
if (isset($headers['Location'])) {
    echo "Location: " . (is_array($headers['Location']) ? implode(', ', $headers['Location']) : $headers['Location']) . "\n";
}
// Print content-type
if (isset($headers['Content-Type'])) {
    echo "Content-Type: " . (is_array($headers['Content-Type']) ? implode(', ', $headers['Content-Type']) : $headers['Content-Type']) . "\n";
}
// Print all headers for debugging
print_r($headers);
