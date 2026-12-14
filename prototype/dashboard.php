<?php

// Ανοίγουμε το session για να έχουμε πρόσβαση
// στα στοιχεία του συνδεδεμένου χρήστη

session_start();

// Συνδέουμε το αρχείο που περιέχει τις κοινές
// συναρτήσεις ελέγχου πρόσβασης

require_once 'includes/functions.php';

// Χρησιμοποιούμε τη συνάρτηση checkLogin για να ελέγξουμε
// αν ο χρήστης έχει συνδεθεί στην εφαρμογή

checkLogin("login.php");

// Παίρνουμε το username από το session
// για να εμφανίσουμε το μήνυμα καλωσορίσματος

$username = $_SESSION['username'];

// Ελέγχουμε τον ρόλο του χρήστη και δημιουργούμε
// έναν πίνακα με τις υπηρεσίες στις οποίες έχει πρόσβαση

if ($_SESSION['role_id'] == 1) {

    $role = "Μέλος";

    $menu = [
        "Κατάλογος βιβλίων" => "member/books.php",
        "Οι κρατήσεις μου" => "member/reservations.php",
        "Οι δανεισμοί μου" => "member/bookloans.php"
    ];

} elseif ($_SESSION['role_id'] == 2) {

    $role = "Βιβλιοθηκονόμος";

    $menu = [
        "Διαχείριση βιβλίων" => "librarian/manage_books.php",
        "Διαχείριση κρατήσεων" => "librarian/manage_reservations.php",
        "Διαχείριση δανεισμών" => "librarian/manage_bookloans.php"
    ];

} else {

    // Αν ο ρόλος του χρήστη δεν είναι αποδεκτός
    // εμφανίζουμε μήνυμα και σταματάμε την εκτέλεση

    echo "Forbidden Action";
    exit;

}

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <!-- Συνδέουμε τα αρχεία css για την εμφάνιση
         του dashboard του χρήστη -->

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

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
            <a href="logout.php">Αποσύνδεση</a>
        </nav>

    </header>

    <main class="container">

        <!-- Εμφανίζουμε το μήνυμα καλωσορίσματος
             με το username και τον ρόλο του χρήστη -->

        <section class="dashboard-welcome">

            <h2>
                Καλώς ήρθες, <?php echo htmlspecialchars($username); ?>
            </h2>

            <p>
                Ρόλος: <?php echo $role; ?>
            </p>

        </section>

        <!-- Εμφανίζουμε τις διαθέσιμες υπηρεσίες
             ανάλογα με τον ρόλο του χρήστη -->

        <section class="services">

            <h2>Οι υπηρεσίες σας</h2>

            <div class="row g-3">

                <?php

                // Ορίζουμε έναν μετρητή για την αρίθμηση
                // των υπηρεσιών που εμφανίζονται στη σελίδα

                $number = 1;

                // Διαβάζουμε με foreach τις επιλογές του μενού
                // και δημιουργούμε μία κάρτα για κάθε υπηρεσία

                foreach ($menu as $title => $link) {

                ?>

                    <div class="col-md-4">

                        <div class="service-card">

                            <span class="service-number">
                                0<?php echo $number; ?>
                            </span>

                            <h3><?php echo $title; ?></h3>

                            <a class="dashboard-link"
                               href="<?php echo $link; ?>">
                                Προβολή →
                            </a>

                        </div>

                    </div>

                <?php

                    $number++;

                }

                ?>

            </div>

        </section>

    </main>

</body>

</html>
