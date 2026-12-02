<?php
require 'db.php';
if (!isset($_SESSION['id']) || arBlokuotas($conn, $_SESSION['vardas'], $_SESSION['ip'])) {
    header('Location: login.php'); 
    exit;
}
if(!($_SESSION['kategorija'] === 'fotografas')) {
    header('Location: index.php');
    exit;
}

$klaida = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pavadinimas = trim($_POST['pavadinimas'] ?? '');
    $kampai = trim($_POST['kampai'] ?? 'sharp');
    $fono_spalva = trim($_POST['fono_spalva'] ?? '#ffffff');
    $remelis = trim($_POST['remelis'] ?? '0');
    $remelio_spalva = trim($_POST['remelio_spalva'] ?? '#ccc');
    $kategorija = trim($_POST['kategorija'] ?? 'other');
    
    if (empty($pavadinimas) || empty($_FILES['failas']['name'])) {
        $klaida = 'Užpildykite pavadinimą ir pasirinkite failą.';
    } 
    else {
        $info = getimagesize($_FILES['failas']['tmp_name']);
        if ($info === false) {
            die('Failas nėra paveikslėlis.');
        }
        else {
            $failas = 'uploads/' . uniqid() . '_' . basename($_FILES['failas']['name']);
            if (move_uploaded_file($_FILES['failas']['tmp_name'], $failas)) {
                $stmt = $conn->prepare("INSERT INTO nuotraukos (vartotojo_id, pavadinimas, failas, data, kampai, fono_spalva, remelis, remelio_spalva, kategorija) VALUES (?, ?, ?, CURDATE(), ?, ?, ?, ?, ?)");
                $stmt->bind_param("issssiss", $_SESSION['id'], $pavadinimas, $failas, $kampai, $fono_spalva, $remelis, $remelio_spalva, $kategorija);
                $stmt->execute();
                header('Location: index.php');
                exit;
            } 
            else {
                $klaida = 'Nepavyko įkelti failo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="lt">
<head><meta charset="UTF-8"><title>Įkelti</title></head>
<body>
    <h2>Įkelti naują nuotrauką</h2>
    <a href="index.php">Atgal į galeriją</a><hr>
    <?php if($klaida): ?><p style="color:red;"><?= htmlspecialchars($klaida) ?></p><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        Pavadinimas: <input type="text" name="pavadinimas"><br><br>
        Kampai: <select name="kampai">
            <option value="sharp">Neapvalinti kampai</option>
            <option value="rounded">Apvalinti kampai</option>
        </select><br><br>
        Fono spalva:<input type="color" name="fono_spalva" value="#ffffff"><br><br>
        Rėmelis: <select name="remelis">
            <option value="0">Plonu rėmeliu</option>
            <option value="1">Storu rėmeliu</option>
        </select><br><br>
        Rėmelio spalva:<input type="color" name="remelio_spalva" value="#ccc"><br><br>
        Kategorija: <select name="kategorija">
            <option value="Kita">Kita</option>
            <option value="Gyvūnai">Gyvūnai</option>
            <option value="Žmonės">Žmonės</option>
            <option value="Gamta">Gamta</option>
            <option value="Aplinka">Aplinka</option>
        </select><br><br>
        Failas: <input type="file" name="failas"><br><br>
        <button type="submit">Įkelti</button>
    </form>
</body>
</html>