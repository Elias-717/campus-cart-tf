<?php
// app/utils/csrf.php
// Lightweight CSRF protection for all state-changing POST forms.
//
// Usage in a PHP page that renders a form:
//   - require the file, then echo csrf_field() inside any POST <form>.
//
// Usage in a handler that processes POST:
//   - require the file, then call csrf_verify() before doing any work.
//     csrf_verify() dies or redirects on failure.

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Return the current session CSRF token, creating one if needed.
 */
function csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

/**
 * Hidden input to drop inside any <form method="POST">.
 */
function csrf_field(): string {
  $t = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
  return '<input type="hidden" name="csrf_token" value="' . $t . '">';
}

/**
 * Validate the submitted token against the session token.
 * On failure, respond 403 and stop. Pass a redirect URL to bounce the
 * user back to a page with an error flag instead of showing a bare 403.
 */
function csrf_verify(?string $redirectOnFail = null): void {
  $sent = $_POST['csrf_token'] ?? '';
  $real = $_SESSION['csrf_token'] ?? '';

  $ok = is_string($sent) && $real !== '' && hash_equals($real, $sent);
  if ($ok) {
    return;
  }

  if ($redirectOnFail) {
    $sep = (strpos($redirectOnFail, '?') === false) ? '?' : '&';
    header("Location: " . $redirectOnFail . $sep . "error=csrf");
    exit;
  }

  http_response_code(403);
  exit("Invalid or missing security token. Please go back and try again.");
}
