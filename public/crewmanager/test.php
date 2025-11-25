<?php
echo "FIREBASE_KEY = " . ($_SERVER['FIREBASE_KEY'] ?? 'NOT SET') . "<br>";
echo "All Server Vars:<br>";
print_r($_SERVER);
?>