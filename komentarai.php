<?php
require 'db.php';
if (!isset($_SESSION['id']) || arBlokuotas($conn, $_SESSION['vardas'], $_SESSION['ip'])) {
    header('Location: login.php'); 
    exit;
}

$nuotraukos_id = isset($_GET['nuotrauka']) ? (int)$_GET['nuotrauka'] : 0;
$klaida = '';

$stmt = $conn->prepare("SELECT n.*, v.vardas FROM nuotraukos n JOIN vartotojai v ON n.vartotojo_id = v.id WHERE n.id = ? AND NOT EXISTS ( SELECT * FROM uzblokavimai WHERE (vardas = v.vardas OR ip = v.ip) )");
$stmt->bind_param("i", $nuotraukos_id);
$stmt->execute();
$nuotrauka = $stmt->get_result()->fetch_assoc();

if (!$nuotrauka) {
    die("Tokia nuotrauka nerasta.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST["text"])) {
        $tekstas = trim($_POST['tekstas'] ?? '');
        
        if (empty($tekstas)) {
            $klaida = 'Komentaras negali būti tuščias.';
        } else {
            $stmt = $conn->prepare("INSERT INTO komentarai (nuotraukos_id, vartotojo_id, tekstas, data) VALUES (?, ?, ?, CURDATE())");
            $stmt->bind_param("iis", $nuotraukos_id, $_SESSION['id'], $tekstas);
            if ($stmt->execute()) {
                header('Location: komentarai.php?nuotrauka=' . $nuotraukos_id);
                exit;
            } else {
                $klaida = 'Nepavyko įrašyti komentaro.';
            }
        }
    }

    if (isset($_POST['del_comment'])) {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM komentarai WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        if ($stmt->execute()) {
            header('Location: komentarai.php?nuotrauka=' . $nuotraukos_id);
            exit;
        } else {
            $klaida = 'Nepavyko ištrinti komentaro.';
        }
    }
}

$sql_kom = "SELECT k.*, v.vardas, v.kategorija as v_kategorija FROM komentarai k JOIN vartotojai v ON k.vartotojo_id = v.id WHERE k.nuotraukos_id = ? ORDER BY k.id DESC";
$stmt = $conn->prepare($sql_kom);
$stmt->bind_param("i", $nuotraukos_id);
$stmt->execute();
$komentarai = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Komentarai: <?= htmlspecialchars($nuotrauka['pavadinimas']) ?></title>
    <style>
        body { font-family: sans-serif; }
        .nuotrauka-blokas { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background: #f9f9f9; text-align: center; }
        .nuotrauka-blokas img { max-width: 100%; max-height: 500px; }
        .komentaras { border-bottom: 1px solid #ddd; padding: 10px 0; }
        .komentaras-meta { font-size: 0.9em; color: #666; margin-bottom: 5px; }
        .info { background: rgba(224, 224, 224, 0.8); padding: 10px; margin-top: 10px; border-radius: 15px; color: #333;}
    </style>
</head>
<body>
    <p><a href="index.php">&larr; Atgal į galeriją</a></p>
    
    <div class="nuotrauka-blokas" style="border-radius:<?= $nuotrauka['kampai'] === 'rounded' ? '25px' : '0px'?>; background-color: <?= $nuotrauka['fono_spalva']?>; border: <?= $nuotrauka['remelis'] == 1 ? '4px solid' : '1px solid'?>; border-color: <?= $nuotrauka['remelio_spalva']?>">
        <img src="<?= htmlspecialchars($nuotrauka['failas']) ?>" alt="Nuotrauka">
        <div class="info">
            <h3><?= htmlspecialchars($nuotrauka['pavadinimas']) ?></h3>
            <p>Autorius: <b><?= htmlspecialchars($nuotrauka['vardas']) ?></b></p>
        </div>
    </div>
    <?php if($_SESSION['kategorija'] !== 'admin'): ?>
        <h3>Palikti komentarą</h3>
        <?php if($klaida): ?><p style="color:red;"><?= htmlspecialchars($klaida) ?></p><?php endif; ?>
        <form method="POST">
            <textarea name="tekstas" rows="4" cols="60" placeholder="Parašykite savo nuomonę apie šią nuotrauką..."></textarea><br><br>
            <button type="submit" name="text">Paskelbti komentarą</button>
        </form>
        <hr>
    <?php endif?>

    <h3>Komentarai (<?= count($komentarai) ?>)</h3>
    <?php if(!$komentarai): ?><p>Komentarų dar nėra. Būkite pirmas!</p><?php endif; ?>
    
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