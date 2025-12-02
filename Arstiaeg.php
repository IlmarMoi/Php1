<?php
// Ühenda SQLite andmebaasiga
$db = new PDO('sqlite:appointments.db');

// Loo andmebaas ja tabel, kui see pole olemas
$db->exec("CREATE TABLE IF NOT EXISTS appointments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    date TEXT NOT NULL,
    time TEXT NOT NULL
)");

// Kontrolli, kas vorm on esitatud
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $date = htmlspecialchars($_POST['date']);
    $time = htmlspecialchars($_POST['time']);
    
    // Lisa broneering andmebaasi
    $stmt = $db->prepare("INSERT INTO appointments (name, email, date, time) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $date, $time]);
    echo "<p>Aeg on edukalt broneeritud!</p>";
}

// Näita kõiki broneeringuid
function showAppointments($db) {
    $stmt = $db->query("SELECT * FROM appointments ORDER BY date, time");
    echo "<h2>Broneeringud:</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Nimi</th><th>Email</th><th>Päev</th><th>Aeg</th></tr>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr><td>".$row['id']."</td><td>".$row['name']."</td><td>".$row['email']."</td><td>".$row['date']."</td><td>".$row['time']."</td></tr>";
    }
    echo "</table>";
}

// Broneeringute kuvamine
showAppointments($db);
?>

<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsti aja broneerimine</title>
</head>
<body>

<h1>Broneeri aeg arstiga</h1>

<form method="post">
    <label for="name">Nimi:</label><br>
    <input type="text" id="name" name="name" required><br><br>

    <label for="email">E-post:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="date">Kuupäev:</label><br>
    <input type="date" id="date" name="date" required><br><br>

    <label for="time">Aeg:</label><br>
    <input type="time" id="time" name="time" required><br><br>

    <input type="submit" value="Broneeri aeg">
</form>

</body>
</html>
