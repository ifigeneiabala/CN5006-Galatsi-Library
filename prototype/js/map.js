// Αποθηκεύουμε τις συντεταγμένες της βιβλιοθήκης
// για να τις χρησιμοποιήσουμε στον χάρτη και στο marker

let coordinates = [38.0155107, 23.7496542];

// Δημιουργούμε τον χάρτη με κέντρο τη βιβλιοθήκη
// και ορίζουμε το επίπεδο μεγέθυνσης στο 16

let map = L.map('map').setView(coordinates, 16);

// Χρησιμοποιούμε το openstreetmap για την εμφάνιση
// του χάρτη και αναφέρουμε την πηγή των δεδομένων του

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Προσθέτουμε ένα marker στη θέση της βιβλιοθήκης
// το οποίο εμφανίζει το όνομά της όταν πατηθεί

L.marker(coordinates)
    .addTo(map)
    .bindPopup('Δημοτική Βιβλιοθήκη Γαλατσίου');

    