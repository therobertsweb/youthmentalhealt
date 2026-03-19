<?php
$host = "localhost";
$dbname = "u668805394_mental_health";
$username = "u668805394_larry";
$password = "Titoale12@";
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Error al conectar con la base de datos: " . $conn->connect_error);
}

if (isset($_POST['q1'], $_POST['q2'], $_POST['q3'], $_POST['q4'], $_POST['q5'], $_POST['q6'], $_POST['q9'])) {

    // Calcular suma total
    $total = $_POST['q1'] + $_POST['q2'] + $_POST['q3'] + $_POST['q4'] + $_POST['q5'] + $_POST['q6'] + $_POST['q9'];

    // Insertar en la base de datos
    $stmt = $conn->prepare("INSERT INTO responses (q1, q2, q3, q4, q5, q6, q9) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("❌ Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("iiiiiii", $_POST['q1'], $_POST['q2'], $_POST['q3'], $_POST['q4'], $_POST['q5'], $_POST['q6'], $_POST['q9']);

    $stmt->execute();
    $stmt->close();
    $conn->close();

    // Mostrar resultado HTML
    echo "<!DOCTYPE html><html lang='es'><head>
        <meta charset='UTF-8'>
        <title>Resultado</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; background: #f0f2f5; }
            .banner {
                padding: 20px;
                border-radius: 10px;
                color: white;
                font-size: 1.2em;
                text-align: center;
                max-width: 600px;
                margin: 40px auto;
            }
            .urgente { background: #c0392b; }
            .moderado { background: #f39c12; }
            .positivo { background: #27ae60; }
        </style>
    </head><body>";

    if ($total >= 22 && $total <= 28) {
        echo "<div class='banner urgente'>📕 You need this book as soon as possible <strong>Warning</strong>.</div>";
    } elseif ($total >= 16 && $total < 22) {
        echo "<div class='banner moderado'>📘 You Should read this book.</div>";
    } elseif ($total < 16) {
        echo "<div class='banner positivo'>📗Write a book about Personal Motivation!</div>";
    } else {
        echo "<div class='banner'>Resultado no clasificado.</div>";
    }

    echo "</body></html>";

} else {
    echo "⚠️Complete all questions.";
}
?>