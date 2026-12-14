<?php

// Ξεκινάμε το session για να μπορούμε να αποθηκεύσουμε
// τα στοιχεία του χρήστη μετά τη σύνδεσή του

session_start();

// Συνδέουμε το αρχείο config.php για την επικοινωνία
// με τη βάση δεδομένων της βιβλιοθήκης

require_once 'includes/config.php';

$message = "";

// Ελέγχουμε αν ο χρήστης έχει υποβάλει τη φόρμα σύνδεσης

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Παίρνουμε το email και το password από τη φόρμα
    // και αφαιρούμε τα περιττά κενά από το email

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ελέγχουμε αν έχουν συμπληρωθεί και τα δύο πεδία

    if ($email === '' || $password === '') {

        $message = "Συμπληρώστε όλα τα πεδία!";

    // Ελέγχουμε αν το email έχει έγκυρη μορφή

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Μη έγκυρη διεύθυνση email!";

    } else {

        // Αναζητούμε τον χρήστη στον πίνακα users
        // με βάση το email που συμπλήρωσε στη φόρμα

        $sql = "SELECT user_id, username, password, role_id
                FROM users WHERE email = ?";

        // Χρησιμοποιούμε prepared statement για την ασφαλή
        // αναζήτηση του χρήστη στη βάση δεδομένων

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        $user = $result->fetch_assoc();

        // Ελέγχουμε αν βρέθηκε ο χρήστης και αν το password
        // που έδωσε αντιστοιχεί στο hash που υπάρχει στη βάση

        if ($user && password_verify($password, $user['password'])) {

            // Ανανεώνουμε το session id μετά την επιτυχημένη
            // σύνδεση για μεγαλύτερη ασφάλεια

            session_regenerate_id(true);

            // Αποθηκεύουμε στο session τα στοιχεία του χρήστη
            // και τον ρόλο του για να τα χρησιμοποιήσουμε
            // στις υπόλοιπες σελίδες της εφαρμογής

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];

            $stmt->close();

            // Μεταφέρουμε τον χρήστη στο dashboard
            // μετά την επιτυχημένη σύνδεση

            header('Location: dashboard.php');
            exit;

        } else {

            // Εμφανίζουμε μήνυμα αν τα στοιχεία σύνδεσης
            // του χρήστη δεν είναι σωστά

            $message = "Λανθασμένο email ή κωδικός πρόσβασης.";

        }

        $stmt->close();

    }

}

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Σύνδεση χρήστη</title>

    <!-- Συνδέουμε τα αρχεία css για την εμφάνιση
         της φόρμας σύνδεσης -->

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

            <h2>Καλώς ήρθατε</h2>

            <p class="auth-description">
                Συνδεθείτε στον λογαριασμό σας.
            </p>

            <?php

            // Εμφανίζουμε το μήνυμα σφάλματος πάνω από τη φόρμα
            // σε περίπτωση που η σύνδεση δεν ολοκληρωθεί

            if ($message != "") {
                echo "<div class='alert alert-danger' role='alert'>$message</div>";
            }

            ?>

            <!-- Δημιουργούμε τη φόρμα σύνδεσης και χρησιμοποιούμε
                 τη μέθοδο post για την αποστολή των στοιχείων.
                 Πριν την αποστολή γίνεται έλεγχος με javascript -->

            <form method="POST" action="login.php"
                  onsubmit="return validateLogin()">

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

                <button type="submit" class="auth-button">
                    Σύνδεση
                </button>

            </form>

            <hr>

            <!-- Προσθέτουμε σύνδεσμο προς τη σελίδα εγγραφής
                 για όσους δεν έχουν ήδη λογαριασμό -->

            <p class="auth-links">
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφή</a>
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
