<?php
declare(strict_types=1);

function assert_account_email_ready(): void
{
    $baseUrl = trim((string)getenv('OPPORA_APP_URL'));
    $parts = parse_url($baseUrl);
    $scheme = strtolower((string)($parts['scheme'] ?? ''));
    $host = strtolower((string)($parts['host'] ?? ''));
    $from = trim((string)getenv('OPPORA_MAIL_FROM'));
    $localHost = in_array($host, ['localhost', '127.0.0.1', '[::1]'], true);

    if (!$parts || !filter_var($baseUrl, FILTER_VALIDATE_URL) ||
        !in_array($scheme, ['http', 'https'], true) || $host === '' ||
        ($scheme !== 'https' && !$localHost) ||
        isset($parts['query']) || isset($parts['fragment']) ||
        isset($parts['user']) || isset($parts['pass']) ||
        !filter_var($from, FILTER_VALIDATE_EMAIL) || !function_exists('mail')) {
        throw new RuntimeException('Email delivery is not configured. Ask the administrator to set OPPORA_APP_URL, OPPORA_MAIL_FROM and the server mail transport.');
    }
}

function account_email_url(string $page, array $params = []): string
{
    assert_account_email_ready();
    $baseUrl = rtrim(trim((string)getenv('OPPORA_APP_URL')), '/');
    $query = http_build_query(['page' => $page] + $params, '', '&', PHP_QUERY_RFC3986);
    return $baseUrl . '/?' . $query;
}

function send_account_email(string $to, string $subject, string $body): void
{
    assert_account_email_ready();
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('The email address for this message is invalid.');
    }

    $from = trim((string)getenv('OPPORA_MAIL_FROM'));
    $headers = [
        'From: Oppora <' . $from . '>',
        'Reply-To: ' . $from,
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ];

    if (!mail($to, $subject, $body, implode("\r\n", $headers))) {
        error_log('Oppora could not hand an account email to the configured mail transport.');
        throw new RuntimeException('The email could not be sent. Please try again later or contact the system administrator.');
    }
}
