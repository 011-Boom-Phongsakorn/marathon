<?php
/**
 * Simple script to generate a bcrypt password hash.
 * Usage: php generate_hash.php <password>
 */

if ($argc < 2) {
    echo "Usage: php generate_hash.php <password>" . PHP_EOL;
    exit(1);
}

$password = $argv[1];
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Password: " . $password . PHP_EOL;
echo "Hash:     " . $hash . PHP_EOL;
echo "You can use this hash in your SQL seed file." . PHP_EOL;
