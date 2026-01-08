<?php
// includes/users.php
declare(strict_types=1);

// Dữ liệu người dùng (không dùng database)
$users = [
    'admin' => [
        'hash' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    'student' => [
        'hash' => password_hash('student123', PASSWORD_DEFAULT),
        'role' => 'user'
    ]
];

function get_users(): array {
    global $users;
    return $users;
}
?>
