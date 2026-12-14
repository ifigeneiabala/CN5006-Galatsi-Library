<?php

// Ορίζουμε τα στοιχεία σύνδεσης με τη βάση δεδομένων

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "galatsi_library";

// Δημιουργούμε τη σύνδεση με τη βάση δεδομένων
// χρησιμοποιώντας την κλάση mysqli

$conn = new mysqli($servername, $username, $password, $dbname);

// Ελέγχουμε αν υπάρχει πρόβλημα κατά τη σύνδεση

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>