<?php
echo "<h3>Part 2: String Handling</h3>";

// 2.1 String functions
echo "<p><strong>2.1: String Functions</strong></p>";
$text = "Full Stack Development with PHP";
echo "<p>String: $text</p>";
echo "<p>Length: " . strlen($text) . "</p>";
echo "<p>Words: " . str_word_count($text) . "</p>";
echo "<p>Reverse: " . strrev($text) . "</p>";
echo "<p>PHP position: " . strpos($text, "PHP") . "</p>";
echo "<p>Replace PHP with JS: " . str_replace("PHP", "JavaScript", $text) . "</p>";
echo "<br>";

// 2.2 Explode and implode
echo "<p><strong>2.2: Explode and Implode</strong></p>";
$fruits = "apple,banana,grape,orange";
$fruitArray = explode(",", $fruits);

echo "<p>After explode:</p>";
foreach($fruitArray as $fruit) {
    echo "<p>$fruit</p>";
}

$joined = implode(" | ", $fruitArray);
echo "<p>After implode: $joined</p>";
echo "<br>";

// 2.3 String security
echo "<p><strong>2.3: String Security</strong></p>";
$input = "<script>alert('test');</script> Welcome";
echo "<p>Original: " . htmlspecialchars($input) . "</p>";
echo "<p>After htmlspecialchars: " . htmlspecialchars($input) . "</p>";

$spaces = "   Hello World   ";
echo "<p>Before trim: '$spaces'</p>";
echo "<p>After trim: '" . trim($spaces) . "'</p>";
?>