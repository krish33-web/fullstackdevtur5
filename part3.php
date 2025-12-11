<?php
// ===============================
// Part 3: File Handling
// ===============================

// Exercise 3.1: Create and Write to a File
$file = fopen("note.txt", "w");
fwrite($file, "This is the first line.\n");
fwrite($file, "This is the second line.\n");
fclose($file);

// Exercise 3.2: Read Entire File
echo "<h2>Exercise 3.2: Read Entire File</h2>";
$file = fopen("note.txt", "r");
$content = fread($file, filesize("note.txt"));
echo nl2br($content);
fclose($file);

// Exercise 3.3: Read Line by Line
echo "<h2>Exercise 3.3: Read Line by Line</h2>";
$file = fopen("note.txt", "r");
while (!feof($file)) {
    $line = fgets($file);
    echo nl2br($line);
}
fclose($file);

// Exercise 3.4: Append and Display Updated Content
echo "<h2>Exercise 3.4: Append and Display Updated Content</h2>";
$file = fopen("note.txt", "a");
fwrite($file, "Appended via PHP tutorial.\n");
fclose($file);

$file = fopen("note.txt", "r");
while (!feof($file)) {
    echo nl2br(fgets($file));
}
fclose($file);



?>
