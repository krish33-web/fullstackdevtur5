<?php
// ===============================
// Part 4: Includes & Error Handling
// ===============================

// Exercise 4.1: Include & Require
echo "<h2>Exercise 4.1: Include & Require</h2>";

// Make sure header.php and footer.php exist in the same folder
require "header.php";   // strict: script stops if missing
echo "<p>This is the main content of the tutorial.</p>";
include "footer.php";   // lenient: script continues if missing


// Exercise 4.2: Error Handling with die()
echo "<h2>Exercise 4.2: Error Handling with die()</h2>";

// Simulate missing file
require "config.php" or die("Required file not found. Contact admin.");


// Exercise 4.3: Try...Catch
echo "<h2>Exercise 4.3: Try...Catch</h2>";

try {
    $num = 0;
    if ($num == 0) {
        throw new Exception("Division by zero error.");
    }
    $result = 10 / $num;
    echo $result;
} catch (Exception $e) {
    echo "Caught exception: " . $e->getMessage();
}
?>
