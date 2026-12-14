<?php

// Δημιουργούμε έναν πίνακα με τις επιλογές του μενού
// και τη σελίδα στην οποία οδηγεί κάθε επιλογή

$menu = [
    "Σύνδεση" => "login.php",
    "Εγγραφή" => "register.php"
];

// Αποθηκεύουμε σε έναν πίνακα τους τίτλους
// και τις περιγραφές των υπηρεσιών της βιβλιοθήκης

$services = [
    "Κατάλογος βιβλίων" => "Ανακαλύψτε τη συλλογή της βιβλιοθήκης.",
    "Κρατήσεις βιβλίων" => "Ενημερωθείτε για τη δυνατότητα κράτησης βιβλίων.",
    "Δανεισμός βιβλίων" => "Γνωρίστε τις υπηρεσίες δανεισμού."
];

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <!-- Ρυθμίσεις για τη σωστή εμφάνιση των ελληνικών
         και την προσαρμογή της σελίδας σε διαφορετικές οθόνες -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη Γαλατσίου</title>

    <!-- Συνδέουμε τα αρχεία css του bootstrap και του leaflet
         καθώς και το δικό μας αρχείο για την εμφάνιση της σελίδας -->

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- Εμφανίζουμε το όνομα της βιβλιοθήκης
         και το μενού στο πάνω μέρος της σελίδας -->

    <header class="site-header">

        <div class="library-brand">
            <h1>Δημοτική Βιβλιοθήκη</h1>
            <p>ΔΗΜΟΣ ΓΑΛΑΤΣΙΟΥ</p>
        </div>

        <nav>

            <?php

            // Χρησιμοποιούμε τη foreach για να εμφανίσουμε
            // όλες τις επιλογές του πίνακα menu

            foreach ($menu as $label => $link) {
                echo "<a href='$link'>$label</a>";
            }

            ?>

        </nav>

    </header>

    <div class="container">

        <!-- Εισαγωγικό κείμενο για την παρουσίαση
             της βιβλιοθήκης στους επισκέπτες της σελίδας -->

        <section class="welcome">

            <h2>Καλώς ήρθατε στη βιβλιοθήκη μας</h2>

            <div class="welcome-line"></div>

            <p>
                Γνωρίστε τη Δημοτική Βιβλιοθήκη Γαλατσίου,
                ενημερωθείτε για τις υπηρεσίες της και
                δημιουργήστε τον προσωπικό σας λογαριασμό.
            </p>

        </section>

        <!-- Χρησιμοποιούμε το carousel του bootstrap για να μπορεί
             ο χρήστης να αλλάζει τις φωτογραφίες της βιβλιοθήκης.
             Οι φωτογραφίες βρίσκονται στον φάκελο pictures -->

        <div id="libraryCarousel" class="carousel slide">

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="pictures/library1.jpg"
                         class="d-block w-100"
                         alt="Ο χώρος της βιβλιοθήκης">
                </div>

                <div class="carousel-item">
                    <img src="pictures/library2.jpg"
                         class="d-block w-100"
                         alt="Ο χώρος της βιβλιοθήκης">
                </div>

                <div class="carousel-item">
                    <img src="pictures/galatsi.jpg"
                         class="d-block w-100"
                         alt="Το Γαλάτσι">
                </div>

            </div>

            <!-- Προσθέτουμε τα κουμπιά με τα οποία ο χρήστης
                 μπορεί να δει την προηγούμενη ή την επόμενη φωτογραφία -->

            <button class="carousel-control-prev" type="button"
                    data-bs-target="#libraryCarousel"
                    data-bs-slide="prev"
                    aria-label="Προηγούμενη φωτογραφία">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button"
                    data-bs-target="#libraryCarousel"
                    data-bs-slide="next"
                    aria-label="Επόμενη φωτογραφία">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>

        <!-- Εμφανίζουμε τις βασικές υπηρεσίες της βιβλιοθήκης
             σε ξεχωριστές κάρτες με τον τίτλο και την περιγραφή τους -->

        <section class="services">

            <h2>Οι υπηρεσίες μας</h2>

            <div class="row g-3">

                <?php

                // Χρησιμοποιούμε τη foreach για να δημιουργήσουμε
                // μία κάρτα για κάθε υπηρεσία του πίνακα services

                $number = 1;

                foreach ($services as $title => $description) {

                ?>

                    <div class="col-md-4">

                        <div class="service-card">

                            <span class="service-number">
                                0<?php echo $number; ?>
                            </span>

                            <h3><?php echo $title; ?></h3>

                            <p><?php echo $description; ?></p>

                        </div>

                    </div>

                <?php

                    // Αυξάνουμε τον αριθμό για την επόμενη κάρτα

                    $number++;

                }

                ?>

            </div>

        </section>

        <!-- Ορίζουμε το σημείο στο οποίο θα εμφανιστεί ο χάρτης
             με την τοποθεσία της βιβλιοθήκης μέσω του map.js -->

        <section class="location">

            <h2>Πού θα μας βρείτε</h2>

            <p>Δημοτική Βιβλιοθήκη Γαλατσίου</p>

            <div id="map"></div>

        </section>

        <?php

        // Συνδέουμε το αρχείο footer.php ώστε να εμφανίζονται
        // οι πηγές των φωτογραφιών στο κάτω μέρος της σελίδας

        include 'includes/footer.php';

        ?>

    </div>

    <!-- Συνδέουμε τα αρχεία javascript που χρειάζονται
         για την εναλλαγή των φωτογραφιών και τη λειτουργία του χάρτη -->

    <script src="bootstrap/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="js/map.js"></script>

</body>
</html>