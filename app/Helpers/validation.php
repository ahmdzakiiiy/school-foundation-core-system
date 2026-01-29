<?php
/**
 * Validation Helper Functions
 */

/**
 * Validate email format
 */
function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 * Requirements: min 8 chars, 1 uppercase, 1 number
 */
function is_valid_password(string $password): bool
{
    if (strlen($password) < 8) {
        return false;
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    
    return true;
}

/**
 * Get password validation error message
 */
function get_password_requirements(): string
{
    return 'Password must be at least 8 characters with 1 uppercase letter and 1 number';
}

/**
 * Validate Indonesian phone number
 */
function is_valid_phone(string $phone): bool
{
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);
    return preg_match('/^(\+62|62|0)[0-9]{9,12}$/', $phone);
}

/**
 * Validate date format (Y-m-d)
 */
function is_valid_date(string $date, string $format = 'Y-m-d'): bool
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate numeric value
 */
function is_numeric_value($value): bool
{
    return is_numeric($value);
}

/**
 * Validate positive integer
 */
function is_positive_int($value): bool
{
    return is_numeric($value) && (int)$value > 0;
}

/**
 * Validate value is in allowed list
 */
function in_array_strict($value, array $allowed): bool
{
    return in_array($value, $allowed, true);
}

/**
 * Clean and validate input string
 */
function clean_input(string $input): string
{
    return trim(htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8'));
}
