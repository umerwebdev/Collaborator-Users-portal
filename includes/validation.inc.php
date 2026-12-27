<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

if (!function_exists('validate_positive_int')) {
    function validate_positive_int(mixed $value): ?int
    {
        $filtered = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $filtered === false ? null : (int) $filtered;
    }
}

if (!function_exists('is_valid_username')) {
    function is_valid_username(string $username): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9_.]{3,20}$/', $username);
    }
}

if (!function_exists('is_valid_email')) {
    function is_valid_email(string $email): bool
    {
        return $email !== '' && strlen($email) <= 100 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('text_length')) {
    function text_length(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }

        $count = preg_match_all('/./u', $value);
        return $count === false ? strlen($value) : $count;
    }
}

if (!function_exists('is_valid_password')) {
    function is_valid_password(string $password): bool
    {
        // Reject NUL bytes and enforce >= 8 UTF-8 characters and <= 72 bytes (bcrypt truncation limit)
        if (str_contains($password, "\0")) {
            return false;
        }

        return text_length($password) >= 8 && strlen($password) <= 72;
    }
}

if (!function_exists('is_valid_role')) {
    /**
     * @param string[] $allowedRoles
     */
    function is_valid_role(string $role, array $allowedRoles): bool
    {
        return in_array($role, $allowedRoles, true);
    }
}

if (!function_exists('is_username_taken')) {
    function is_username_taken(PDO $pdo, string $username, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $pdo->prepare('SELECT 1 FROM site_users WHERE username = :username AND id != :exclude_id LIMIT 1');
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->bindValue(':exclude_id', $excludeUserId, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM site_users WHERE username = :username LIMIT 1');
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchColumn() !== false;
    }
}

if (!function_exists('is_email_taken')) {
    function is_email_taken(PDO $pdo, string $email, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $pdo->prepare('SELECT 1 FROM site_users WHERE email = :email AND id != :exclude_id LIMIT 1');
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':exclude_id', $excludeUserId, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare('SELECT 1 FROM site_users WHERE email = :email LIMIT 1');
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchColumn() !== false;
    }
}
