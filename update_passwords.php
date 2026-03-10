<?php
$conn = new mysqli('localhost', 'root', '', 'food2save');

$sql = "SELECT id, password FROM users";
$result = $conn->query($sql);

while ($user = $result->fetch_assoc()) {
    // Only hash if NOT already hashed (bcrypt starts with $2y$)
    if (substr($user['password'], 0, 4) !== '$2y$') {
        $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$hashed' WHERE id = " . $user['id']);
        echo "Updated user ID: " . $user['id'] . "<br>";
    }
}

echo "Done! Delete this file now.";
?>