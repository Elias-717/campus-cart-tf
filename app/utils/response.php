<?php
// app/utils/response.php
// Small helpers for consistent JSON responses and redirects.

/**
 * Send a JSON response and stop.
 */
function json_response($data, int $status = 200): void {
  http_response_code($status);
  header("Content-Type: application/json; charset=UTF-8");
  echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  exit;
}

/**
 * Redirect to a path and stop. Optionally append query params.
 * Example: redirect("../../public/cart.php", ["error" => "empty"]);
 */
function redirect(string $path, array $params = []): void {
  if (!empty($params)) {
    $path .= (strpos($path, '?') === false ? '?' : '&') . http_build_query($params);
  }
  header("Location: $path");
  exit;
}
