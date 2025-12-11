<?php
// ===============================
// Step 1: Simulate Form Data
// ===============================
$name = "John Doe";
$email = "john@example.com";
$message = "Hello there!";

// ===============================
// Step 2: Sanitize Inputs
// ===============================
$name = htmlspecialchars(trim($name));
$email = htmlspecialchars(trim($email));
$message = htmlspecialchars(trim($message));

// ===============================
// Step 3: Format Data
// ===============================
$timestamp = date("Y-m-d H:i:s");
$entry = "$timestamp,$name,$email,$message\n";

// ===============================
// Step 4: Append to contacts.csv
// ===============================
$file = fopen("contacts.csv", "a");
fwrite($file, $entry);
fclose($file);

// ===============================
// Step 5: Display All Contacts
// ===============================
echo "<h2>Contact Log</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Timestamp</th><th>Name</th><th>Email</th><th>Message</th></tr>";

if (file_exists("contacts.csv")) {
    $file = fopen("contacts.csv", "r");
    while (($line = fgetcsv($file)) !== false) {
        echo "<tr>";
        foreach ($line as $cell) {
            echo "<td>" . htmlspecialchars($cell) . "</td>";
        }
        echo "</tr>";
    }
    fclose($file);
} else {
    echo "<tr><td colspan='4'>No contacts found.</td></tr>";
}

echo "</table>";
?>
