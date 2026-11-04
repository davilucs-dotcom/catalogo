<?php
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!is_string($requestPath)) {
    http_response_code(400);
    exit;
}

$decodedPath = rawurldecode($requestPath);
foreach (explode('/', str_replace('\\', '/', $decodedPath)) as $segment) {
    if ($segment !== '' && $segment[0] === '.') {
        http_response_code(404);
        exit;
    }
}

if (preg_match('~(?:^|/)uploads/.*\.(?:php[0-9]*|phtml|phar|cgi|fcgi|pl|fpl|rb)$~i', $decodedPath)) {
    http_response_code(404);
    exit;
}

return false;
