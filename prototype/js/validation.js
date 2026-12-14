/**
 * Ελέγχει αν έχουν συμπληρωθεί όλα τα πεδία της φόρμας εγγραφής
 *
 * @returns {boolean} Αν επιτρέπεται η υποβολή της φόρμας
 */

function validateForm() {

    // Παίρνουμε τις τιμές των πεδίων της φόρμας εγγραφής
    // και αφαιρούμε τα περιττά κενά από το username και το email

    let username = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let role = document.getElementById("role_id").value;
    let code = document.getElementById("registration_code").value;

    // Αν κάποιο πεδίο είναι κενό εμφανίζουμε μήνυμα
    // και σταματάμε την υποβολή της φόρμας

    if (username === "" || email === "" || password === "" ||
        role === "" || code === "") {

        alert("Συμπληρώστε όλα τα πεδία!");
        return false;

    }

    // Αν έχουν συμπληρωθεί όλα τα πεδία επιτρέπουμε
    // την αποστολή των στοιχείων στο register.php

    return true;

}


/**
 * Ελέγχει αν έχουν συμπληρωθεί τα πεδία της φόρμας σύνδεσης
 *
 * @returns {boolean} Αν επιτρέπεται η υποβολή της φόρμας
 */

function validateLogin() {

    // Παίρνουμε το email και το password από τη φόρμα σύνδεσης

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    // Ελέγχουμε αν ο χρήστης έχει αφήσει κάποιο πεδίο κενό
    // και εμφανίζουμε το αντίστοιχο μήνυμα

    if (email === "" || password === "") {

        alert("Συμπληρώστε όλα τα πεδία!");
        return false;

    }

    // Επιτρέπουμε την αποστολή των στοιχείων στο login.php

    return true;

}