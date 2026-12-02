<?php
require 'db.php';
$klaida = '';
$sekme = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vardas = $_POST['vardas'] ?? '';
    $email = $_POST['el_pastas'] ?? '';
    $slaptazodis = $_POST['slaptazodis'] ?? '';
    $kategorija = $_POST['kategorija'] ?? 'fotografas';

    if (empty($vardas) || empty($email) || empty($slaptazodis)) {
        $klaida = 'Prašome užpildyti visus laukus.';
    } 
    elseif (!preg_match('/^[a-zA-Z0-9ąčęėįšųūžĄČĘĖĮŠŲŪŽ\s]+$/u', $vardas)) {
        $klaida = 'Vardas gali būti sudarytas tik iš raidžių ir skaičių.';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $klaida = 'Neteisingas el. pašto formatas.';
    }
    else {
        $stmt = $conn->prepare("SELECT id FROM vartotojai WHERE el_pastas = ?");
        if (false === $stmt) {
            die("Negaliu paruošti: " . $conn->error); 
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->fetch_assoc()) {
            $klaida = 'Vartotojas su tokiu el. paštu jau egzistuoja.';
        } else {

            $stmt2 = $conn->prepare("SELECT id FROM vartotojai WHERE vardas = ?");
            if (false === $stmt) { 
                die("Negaliu paruošti: " . $conn->error); 
            }
            $stmt2->bind_param("s", $vardas);
            $stmt2->execute();
            $result2 = $stmt2->get_result();

            if ($result2->fetch_assoc()) {
                $klaida = 'Vartotojas su tokiu vardu jau egzistuoja.';
            } else {
                $hash = password_hash($slaptazodis, PASSWORD_DEFAULT);
                $ip = $_SERVER['REMOTE_ADDR'];
                $stmt = $conn->prepare("INSERT INTO vartotojai (vardas, el_pastas, slaptazodis, kategorija, ip) VALUES (?, ?, ?, ?, ?)");
                if (false === $stmt) {
                    die("Negaliu paruošti: " . $conn->error);
                }
                
                $stmt->bind_param("sssss", $vardas, $email, $hash, $kategorija, $ip);
                
                if ($stmt->execute()) {
                    $sekme = 'Registracija sėkminga! Galite prisijungti.';
                } else {
                    $klaida = 'Įvyko klaida registruojantis: ' . $stmt->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lt">
<head><meta charset="UTF-8"><title>Registracija</title></head>
<body>
    <h2>Registracija</h2>
    <?php if($klaida): ?><p style="color:red;"><?= htmlspecialchars($klaida) ?></p><?php endif; ?>
    <?php if($sekme): ?><p style="color:green;"><?= htmlspecialchars($sekme) ?></p><?php endif; ?>
    
    <form method="POST">
        Vardas: <input type="text" name="vardas" value="<?= htmlspecialchars($_POST['vardas'] ?? '') ?>"><br><br>
        El. paštas: <input type="text" name="el_pastas" value="<?= htmlspecialchars($_POST['el_pastas'] ?? '') ?>"><br><br>
        Slaptažodis: <input type="password" name="slaptazodis"><br><br>
        Kategorija: 
        <select name="kategorija">
            <option value="fotografas">Fotografas</option>
            <option value="vertintojas">Vertintojas</option>
        </select><br><br>
        <button type="submit">Registruotis</button>
    </form>
    <p><a href="login.php">Jau turite paskyrą? Prisijunkite.</a></p>
</body>
</html>