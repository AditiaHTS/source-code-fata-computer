<?php
// File untuk generate password hash
$password = 'admin123'; // Password yang ingin di-hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> $password</p>";
echo "<p><strong>Hash:</strong> <code>$hash</code></p>";
echo "<hr>";
echo "<h3>SQL Query untuk Insert Admin:</h3>";
echo "<pre>";
echo "DELETE FROM admin;\n";
echo "INSERT INTO admin (username, password, nama) VALUES \n";
echo "('admin', '$hash', 'Administrator');";
echo "</pre>";
?>