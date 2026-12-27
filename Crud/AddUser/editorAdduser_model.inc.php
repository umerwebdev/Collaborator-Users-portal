<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function editor_add_user(PDO $pdo, string $username, string $email, string $password, string $role): void
{
    $query = 'INSERT INTO site_users (username, email, password, role) VALUES (:username, :email, :password, :role)';
    $stmt = $pdo->prepare($query);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
    $stmt->bindValue(':role', $role, PDO::PARAM_STR);
    $stmt->execute();
}
