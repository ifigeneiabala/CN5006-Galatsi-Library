<?php

// Ανοίγουμε το session για να έχουμε πρόσβαση
// στα στοιχεία του συνδεδεμένου χρήστη

session_start();

// Συνδέουμε το αρχείο που περιέχει τις κοινές
// συναρτήσεις ελέγχου πρόσβασης

require_once '../includes/functions.php';

// Ελέγχουμε αν ο χρήστης έχει συνδεθεί στην εφαρμογή

checkLogin("../login.php");

// Επιτρέπουμε την πρόσβαση στη σελίδα μόνο στους
// βιβλιοθηκονόμους που έχουν role_id ίσο με 2

checkRole(2);

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Διαχείριση κρατήσεων</title>

    <!-- Συνδέουμε τα κοινά αρχεία css της εφαρμογής -->

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <!-- Εμφανίζουμε το όνομα της βιβλιοθήκης
         και την επιλογή αποσύνδεσης του χρήστη -->

    <header class="site-header">

        <div class="library-brand">
            <h1>Δημοτική Βιβλιοθήκη</h1>
            <p>ΔΗΜΟΣ ΓΑΛΑΤΣΙΟΥ</p>
        </div>

        <nav>
            <a href="../logout.php">Αποσύνδεση</a>
        </nav>

    </header>

    <main class="container">

        <!-- Δημιουργούμε τη σελίδα διαχείρισης κρατήσεων
             η λειτουργία της οποίας θα υλοποιηθεί
             στο δεύτερο μέρος της εργασίας -->

        <section class="dashboard-welcome">

            <p class="dashboard-subtitle">
                ΠΡΟΣΩΠΙΚΟΣ ΧΩΡΟΣ
            </p>

            <h2>Διαχείριση κρατήσεων</h2>

        </section>

        <!-- Προσθέτουμε σύνδεσμο για την επιστροφή
             στον προσωπικό χώρο του χρήστη -->

        <a class="dashboard-link" href="../dashboard.php">
            ← Επιστροφή στο Dashboard
        </a>

    </main>

</body>

</html>