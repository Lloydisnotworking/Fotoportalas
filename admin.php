<?php
require 'db.php';
if (!isset($_SESSION['id']) || arBlokuotas($conn, $_SESSION['vardas'], $_SESSION['ip'])) {
    header('Location: login.php'); 
    exit;
}
if ($_SESSION['kategorija'] !== 'admin') { 
    die('Neturite teisių patekti į šį puslapį.'); 
}


$result = $conn->query("SELECT * FROM vartotojai ORDER BY vardas ASC");
$vartotojai = $result->fetch_all(MYSQLI_ASSOC);

$filtras_vartotojas = $_GET["filtras_vartotojas"] ?? '';
$sql_kom = "SELECT k.*, v.vardas, v.kategorija as v_kategorija FROM komentarai k JOIN vartotojai v ON k.vartotojo_id = v.id WHERE v.vardas = ? ORDER BY k.data DESC";
$stmt = $conn->prepare($sql_kom);
$stmt->bind_param("s", $filtras_vartotojas);
$stmt->execute();
$komentarai = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if($_SERVER["REQUEST_METHOD"] === "POST") {


    if(isset($_POST["ban_name"])) {
        $vardas = $_POST['vardas'];
        $vartotojo_id = $_POST['id'];
        $admin_id = $_SESSION['id'];

        $stmt = $conn->prepare("INSERT INTO uzblokavimai (vardas, vartotojo_id, data, admino_id) VALUES (?, ?, CURDATE(), ?)");
        $stmt->bind_param("sii", $vardas, $vartotojo_id, $admin_id);
        if ($stmt->execute()) {
            header('Location: admin.php');
            exit;
        } else {
            $klaida = 'Nepavyko užblokuoti.';
        }
    }

    if(isset($_POST["unban_name"])) {
        $vardas = $_POST['vardas'];
        $vartotojo_id = $_POST['id'];
        $admin_id = $_SESSION['id'];

        $stmt = $conn->prepare("DELETE FROM uzblokavimai WHERE vardas = ?");
        $stmt->bind_param("s", $vardas);
        $stmt->execute();
        if ($stmt->execute()) {
            header('Location: admin.php');
            exit;
        } else {
            $klaida = 'Nepavyko atblokuoti.';
        }
    }

    if(isset($_POST["ban_ip"])) {
        $ip = $_POST['ip'];
        $admin_id = $_SESSION['id'];

        $stmt = $conn->prepare("INSERT INTO uzblokavimai (ip, data, admino_id) VALUES (?, CURDATE(), ?)");
        $stmt->bind_param("si", $ip, $admin_id);
        if ($stmt->execute()) {
            header('Location: admin.php');
            exit;
        } else {
            $klaida = 'Nepavyko užblokuoti.';
        }
    }

    if(isset($_POST["unban_ip"])) {
        $ip = $_POST['ip'];
        $admin_id = $_SESSION['id'];

        $stmt = $conn->prepare("DELETE FROM uzblokavimai WHERE ip = ?");
        $stmt->bind_param("s", $ip);
        if ($stmt->execute()) {
            header('Location: admin.php');
            exit;
        } else {
            $klaida = 'Nepavyko atblokuoti.';
        }
    }

    if (isset($_POST['del_comment'])) {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM komentarai WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->execute()) {
            header('Location: admin.php');
            exit;
        } else {
            $klaida = 'Nepavyko ištrinti komentaro.';
        }
    }
}



?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <style>
        body { font-family: sans-serif; }
        .komentaras { border-bottom: 1px solid #ddd; padding: 10px 0; }
        .komentaras-meta { font-size: 0.9em; color: #666; margin-bottom: 5px; }
    </style>
</head>
<body>
    <h2>Administratoriaus panelė</h2>
    <a href="index.php">Galerija</a> | <a href="logout.php">Atsijungti</a><hr>
    <h3>Vartotojų sąrašas</h3>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Vardas</th><th>El. paštas</th><th>Kategorija</th><th>Paskutintis IP adresas</th><th>Blokuotas</th><th colspan="2">Blokavimas</th></tr>
        <?php foreach($vartotojai as $v): ?>
            <?php 
                $stmt2 = $conn->prepare("SELECT id FROM uzblokavimai WHERE vardas = ?");
                $stmt2->bind_param("s", $v['vardas']);
                $stmt2->execute();
                $banned_name = $stmt2->get_result()->fetch_assoc();

                $stmt2 = $conn->prepare("SELECT id FROM uzblokavimai WHERE ip = ?");
                $stmt2->bind_param("s", $v['ip']);
                $stmt2->execute();
                $banned_ip = $stmt2->get_result()->fetch_assoc();
            ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= htmlspecialchars($v['vardas']) ?></td>
            <td><?= htmlspecialchars($v['el_pastas']) ?></td>
            <td><?= $v['kategorija'] ?></td>
            <td><?= $v['ip'] ?></td>
            <td><?= arBlokuotas($conn, $v['vardas'], $v['ip']) ? 'Taip' : 'Ne' ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="vardas" value="<?=$v['vardas'] ?>">
                    <input type="hidden" name="id" value="<?=$v['id'] ?>">
                    <?php if($banned_name): ?>
                        <button type="submit" name="unban_name">Atblokuoti vardą</button>
                    <?php else: ?>
                        <button type="submit" name="ban_name">Blokuoti pagal vardą</button>
                    <?php endif; ?>
                </form>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="ip" value="<?=$v['ip']?>">
                    <?php if($banned_ip): ?>
                        <button type="submit" name="unban_ip">Atblokuoti IP</button>
                    <?php else: ?>
                        <button type="submit" name="ban_ip">Blokuoti pagal IP</button>
                    <?php endif; ?>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <h3>Išrinkti komentarus</h3>
    <form method="GET">
        Vartotojas:
        <select name="filtras_vartotojas">
            <option value="">---</option>
            <?php foreach($vartotojai as $v): ?>
                <option value="<?= $v['vardas'] ?>"><?= $v['vardas'] ?></option>
            <?php endforeach;?>
        </select>
        <button type="submit">Išrinkti</button>
    </form>

    <?php foreach($komentarai as $k): ?>
        <div class="komentaras">
            <div class="komentaras-meta">
                <b><?= htmlspecialchars($k['vardas']) ?></b> 
                <?= gautiVartotojoReitingus($conn, $k['vartotojo_id'], $k['v_kategorija']) ?> 
                | <?= htmlspecialchars($k['data']) ?>
            </div>
            <?php if($_SESSION['kategorija'] === 'admin'): ?>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Tikrai ištrinti šį komentarą?');">
                <input type="hidden" name="id" value="<?=$k['id']?>">
                <button type="submit" name="del_comment">Trinti komentarą</button>
            </form>
            <?php endif; ?>
            <p><?= nl2br(htmlspecialchars($k['tekstas'])) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>