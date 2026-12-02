<?php
require "db.php";
$klaida = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['el_pastas'] ?? '';
    $slaptazodis = $_POST['slaptazodis'] ?? '';
    
    if (empty($email) || empty($slaptazodis)) {
        $klaida = 'Prašome užpildyti visus laukus.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM vartotojai WHERE el_pastas = ?");
        if (false === $stmt) { die("Negaliu paruošti: " . $conn->error); }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $vartotojas = $stmt->get_result()->fetch_assoc();
        
        if ($vartotojas && password_verify($slaptazodis, $vartotojas['slaptazodis'])) {
            if (arBlokuotas($conn, $vartotojas['vardas'], $vartotojas['ip'])) {
                $klaida = 'Jūsų paskyra yra užblokuota.';
            } else {
                $_SESSION['id'] = $vartotojas['id'];
                $_SESSION['vardas'] = $vartotojas['vardas'];
                $_SESSION['kategorija'] = $vartotojas['kategorija'];

                $ip = $_SERVER['REMOTE_ADDR'];
                $_SESSION['ip'] = $ip;

                $upd = $conn->prepare("UPDATE vartotojai SET ip = ? WHERE id = ?");
                $upd->bind_param("si", $ip, $vartotojas['id']);
                $upd->execute();
                
                header('Location: index.php');
                exit;
            }
        } else {
            $klaida = 'Neteisingi prisijungimo duomenys.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="lt">
<head><meta charset="UTF-8"><title>Prisijungimas</title></head>
<body>
    <h2>Prisijungimas prie Fotografijų portalo</h2>
    <?php if($klaida): ?><p style="color:red;"><?= htmlspecialchars($klaida) ?></p><?php endif; ?>
    <form method="POST">
        El. paštas: <input type="text" name="el_pastas"><br><br>
        Slaptažodis: <input type="password" name="slaptazodis"><br><br>
        <button type="submit">Prisijungti</button>
    </form>
    <p>Neturite paskyros? <a href="register.php">Registruokitės čia.</a></p>
</body>
</html>