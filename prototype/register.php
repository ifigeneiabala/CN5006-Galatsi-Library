<?php

// Συνδέουμε το αρχείο config.php για την επικοινωνία
// με τη βάση δεδομένων της βιβλιοθήκης

require_once 'includes/config.php';

// Ορίζουμε τις μεταβλητές για τα μηνύματα
// επιτυχίας ή αποτυχίας της εγγραφής

$message = "";
$message_type = "danger";

// Ελέγχουμε αν ο χρήστης έχει υποβάλει τη φόρμα εγγραφής

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Παίρνουμε τα στοιχεία που συμπλήρωσε ο χρήστης
    // και αφαιρούμε τα περιττά κενά από το username και το email

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';
    $registration_code = $_POST['registration_code'] ?? '';

    // Ελέγχουμε αν έχουν συμπληρωθεί όλα τα πεδία της φόρμας

    if ($username === '' || $email === '' || $password === '' ||
        $role_id === '' || $registration_code === '') {

        $message = "Συμπληρώστε όλα τα πεδία!";

    // Ελέγχουμε αν το email έχει έγκυρη μορφή

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Μη έγκυρη διεύθυνση email!";

    // Ελέγχουμε αν τα στοιχεία ξεπερνούν το επιτρεπόμενο μήκος

    } elseif (strlen($username) > 50 || strlen($email) > 100 ||
              strlen($password) > 72) {

        $message = "Υπέρβαση επιτρεπόμενου μήκους πεδίου!";

    // Ελέγχουμε αν ο ειδικός κωδικός εγγραφής
    // αντιστοιχεί στον ρόλο που επέλεξε ο χρήστης

    } elseif (($role_id === '1' && $registration_code === 'MEMB2026') ||
              ($role_id === '2' && $registration_code === 'LIBR2026')) {

        // Μετατρέπουμε το password σε hash ώστε να μην
        // αποθηκεύεται στην αρχική του μορφή στη βάση

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Ετοιμάζουμε το sql query για την προσθήκη
        // του νέου χρήστη στον πίνακα users

        $sql = "INSERT INTO users (username, email, password, role_id)
                VALUES (?, ?, ?, ?)";

        // Χρησιμοποιούμε prepared statement για την ασφαλή
        // εισαγωγή των στοιχείων του χρήστη στη βάση

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sssi", $username, $email, $hashed_password, $role_id);

        // Προσπαθούμε να αποθηκεύσουμε τον χρήστη
        // και εμφανίζουμε το αντίστοιχο μήνυμα

        try {

            $stmt->execute();

            $message = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
            $message_type = "success";

        } catch (mysqli_sql_exception $e) {

            // Ελέγχουμε αν υπάρχει ήδη χρήστης
            // με το ίδιο username ή email στη βάση

            if ($e->getCode() == 1062) {

                $message = "Το username ή το email χρησιμοποιείται ήδη!";

            } else {

                $message = "Η εγγραφή απέτυχε!";

            }

        }

        $stmt->close();

    } else {

        $message = "Λανθασμένος ρόλος ή κωδικός εγγραφής!";

    }

}

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Εγγραφή χρήστη</title>

    <!-- Συνδέουμε τα αρχεία css για την εμφάνιση
         της φόρμας εγγραφής -->

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- Εμφανίζουμε το όνομα της βιβλιοθήκης
         στο πάνω μέρος της σελίδας -->

    <header class="site-header">

        <div class="library-brand">
            <h1>Δημοτική Βιβλιοθήκη</h1>
            <p>ΔΗΜΟΣ ΓΑΛΑΤΣΙΟΥ</p>
        </div>

    </header>

    <div class="container">

        <div class="auth-card">

            <h2>Δημιουργία λογαριασμού</h2>

            <p class="auth-description">
                Εγγραφείτε στη Δημοτική Βιβλιοθήκη Γαλατσίου.
            </p>

            <?php

            // Εμφανίζουμε το μήνυμα επιτυχίας ή αποτυχίας
            // πάνω από τη φόρμα εγγραφής

            if ($message != "") {
                echo "<div class='alert alert-$message_type' role='alert'>
                        $message
                      </div>";
            }

            ?>

            <!-- Δημιουργούμε τη φόρμα εγγραφής και χρησιμοποιούμε
                 τη μέθοδο post για την αποστολή των στοιχείων.
                 Πριν την αποστολή γίνεται έλεγχος με javascript -->

            <form method="POST" action="register.php"
                  onsubmit="return validateForm()">

                <div class="mb-3">

                    <label for="username" class="form-label">
                        Όνομα χρήστη
                    </label>

                    <input type="text" name="username"
                           id="username" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="email" name="email"
                           id="email" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label for="password" class="form-label">
                        Κωδικός πρόσβασης
                    </label>

                    <input type="password" name="password"
                           id="password" class="form-control" required>

                </div>

                <!-- Δίνουμε στον χρήστη τη δυνατότητα να επιλέξει
                     αν θα εγγραφεί ως μέλος ή βιβλιοθηκονόμος -->

                <div class="mb-3">

                    <label for="role_id" class="form-label">
                        Ρόλος
                    </label>

                    <select name="role_id" id="role_id"
                            class="form-select" required>

                        <option value="">Επιλέξτε ρόλο</option>
                        <option value="1">Μέλος</option>
                        <option value="2">Βιβλιοθηκονόμος</option>

                    </select>

                </div>

                <!-- Ο χρήστης συμπληρώνει τον ειδικό κωδικό
                     εγγραφής που αντιστοιχεί στον ρόλο του -->

                <div class="mb-3">

                    <label for="registration_code" class="form-label">
                        Ειδικός κωδικός εγγραφής
                    </label>

                    <input type="password" name="registration_code"
                           id="registration_code"
                           class="form-control" required>

                </div>

                <button type="submit" class="auth-button">
                    Εγγραφή
                </button>

            </form>

            <hr>

            <!-- Προσθέτουμε σύνδεσμο για τους χρήστες
                 που έχουν ήδη λογαριασμό στην εφαρμογή -->

            <p class="auth-links">
                Έχετε ήδη λογαριασμό;
                <a href="login.php">Σύνδεση</a>
            </p>

        </div>

        <p class="back-link">
            <a href="index.php">← Επιστροφή στην αρχική σελίδα</a>
        </p>

    </div>

    <!-- Συνδέουμε το αρχείο javascript για τον έλεγχο
         των στοιχείων πριν την υποβολή της φόρμας -->

    <script src="js/validation.js"></script>

</body>

</html>