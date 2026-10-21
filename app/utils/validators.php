<?php
// app/utils/validators.php
// Reusable input validation helpers.

/** Trim a POST/GET value to a string (never null). */
function clean_str($value): string {
  return trim((string)($value ?? ''));
}

/** Basic email validity check. */
function is_valid_email(string $email): bool {
  return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

/** Positive integer check (e.g. quantities, ids). */
function is_positive_int($value): bool {
  return is_numeric($value) && (int)$value > 0 && (float)$value == (int)$value;
}

/** Non-negative money amount check. */
function is_valid_price($value): bool {
  return is_numeric($value) && (float)$value >= 0;
}

/**
 * Ensure every key in $required is present and non-empty in $data.
 * Returns the first missing key, or null if all present.
 */
function first_missing(array $data, array $required): ?string {
  foreach ($required as $key) {
    if (!isset($data[$key]) || clean_str($data[$key]) === '') {
      return $key;
    }
  }
  return null;
}
