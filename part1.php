<?php  

// -----------------------------
// Exercise 1.1: greetUser()
// -----------------------------
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}

echo greetUser("Krish") . "<br><br>";


// -----------------------------
// Exercise 1.2: calculateArea()
// -----------------------------
function calculateArea($length, $width) {
    return $length * $width;
}

$area = calculateArea(5, 10);
echo "The area is: $area <br><br>";


// -----------------------------
// Exercise 1.3: Variable Scope
// -----------------------------

$globalVar = "I am global";

//  Attempt to echo global variable without 'global'
function testScope1() {
    // This will NOT work because $globalVar is not in local scope
    echo "Inside testScope1(): ";
    echo isset($globalVar) ? $globalVar : "Cannot access global variable<br>";
}

testScope1();

// ✅ Correct way: use 'global' keyword
function testScope2() {
    global $globalVar;
    echo "Inside testScope2(): $globalVar<br>";
}

testScope2();

?>
