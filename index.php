<?php
session_start();

class Passenger {
    private $name;
    private $age;
    private $seatNumber;

    public function __construct($name, $age, $seatNumber) {
        $this->name = $name;
        $this->age = $age;
        $this->seatNumber = strtoupper($seatNumber);
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }

    public function getSeatNumber() {
        return $this->seatNumber;
    }
}

// INICIALIZAR ARRAY DE RESERVAS
if (!isset($_SESSION['reservations'])) {
    $_SESSION['reservations'] = [];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $seatNumber = strtoupper($_POST["seatNumber"]);

    // Verificar se assento já está reservado
    if (isset($_SESSION['reservations'][$seatNumber])) {
        $message = "❌ Assento já reservado!";
    } else {
        $passenger = new Passenger($name, $age, $seatNumber);
        $_SESSION['reservations'][$seatNumber] = $passenger;
        $message = "✅ Reserva confirmada com sucesso!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reserva de Passageiros</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1544620347-79b443c113f3?q=80&w=2070&auto=format&fit=crop');
    background-size: cover;
    margin: 0;
    padding: 50px;
    color: white;
}

.container {
    background: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius: 10px;
    color: black;
    max-width: 600px;
    margin: auto;
}

h2 {
    text-align: center;
}

form {
    margin-bottom: 20px;
}

input {
    padding: 8px;
    margin: 5px 0;
    width: 100%;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    padding: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
}

button:hover {
    background: #0056b3;
}

.message {
    margin: 10px 0;
    font-weight: bold;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

table, th, td {
    border: 1px solid #ccc;
}

th, td {
    padding: 10px;
    text-align: center;
}

th {
    background-color: #f2f2f2;
    color: black;
}

</style>
</head>
<body>

<div class="container">

    <h2>Sistema de Reservas de Passageiros</h2>

    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="name" required>

        <label>Idade:</label>
        <input type="number" name="age" required>

        <label>Número do Assento (Ex: 12A):</label>
        <input type="text" name="seatNumber" required>

        <button type="submit">Reservar Assento</button>
    </form>

    <div class="message"><?= $message ?></div>

    <h3>Painel de Assentos Reservados</h3>

    <table>
        <thead>
            <tr>
                <th>Assento</th>
                <th>Nome</th>
                <th>Idade</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($_SESSION['reservations'] as $seat => $passenger) {
                echo "<tr>";
                echo "<td>" . $seat . "</td>";
                echo "<td>" . $passenger->getName() . "</td>";
                echo "<td>" . $passenger->getAge() . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</div>

</body>
</html>