<?php
// Utility to generate a password hash for creating users.
// IMPORTANT: Do NOT store real passwords in this file or commit them to version control.
// Usage (recommended):
//   php generate_hash.php 'YourSecurePassword'
// This script prints a password hash suitable for storing in the database.
if (PHP_SAPI !== 'cli') {
	echo "This script should be run from the command line.\n";
	exit(1);
}
if ($argc < 2) {
	echo "Usage: php generate_hash.php 'YourPassword'\n";
	exit(1);
}
$password_to_hash = $argv[1];
echo password_hash($password_to_hash, PASSWORD_DEFAULT) . PHP_EOL;
?>