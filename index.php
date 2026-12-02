<?php
require 'db.php';
if (!isset($_SESSION['id']) || arBlokuotas($conn, $_SESSION['vardas'], $_SESSION['ip'])) {
    header('Location: login.php'); 
    exit;
}
$kategoriju_filtras = $_GET['kategoriju_filtras'] ?? '';
$sql = "SELECT n.*, v.vardas, v.ip, v.kategorija as v_kategorija
        FROM nuotraukos n 
        JOIN vartotojai v ON n.vartotojo_id = v.id 
        WHERE (n.kategorija = ? OR ? = '') 
        AND NOT EXISTS ( SELECT * FROM uzblokavimai WHERE (vardas = v.vardas OR ip = v.ip) ) 
        ORDER BY n.id DESC";
$stmt = $conn-> prepare($sql);
$stmt->bind_param("ss", $kategoriju_filtras, $kategoriju_filtras);
$stmt->execute();
$nuotraukos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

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

    if(isset($_POST['del_photo'])) {
        $id = $_POST['id'];

        $stmt = $conn->prepare("SELECT failas FROM nuotraukos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $failas = $stmt->get_result()->fetch_assoc()['failas'] ?? null;

        $stmt = $conn->prepare("DELETE FROM komentarai WHERE nuotraukos_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM nuotraukos_reitingai WHERE nuotraukos_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM nuotraukos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($failas && file_exists("uploads/" . $failas)) {
            unlink("uploads/" . $failas);
        }
        header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=istrinta');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Fotografijų portalas - Benas Jakavičius</title>
    <style>
        body { font-family: sans-serif; }
        .galerija { display: flex; flex-wrap: wrap; gap: 5px;}
        .nuotrauka { margin-bottom: 15px; padding: 10px; width: 320px; min-height: 457px; display: inline-block; vertical-align: top; margin-right: 10px;box-sizing: border-box;}
        .nuotrauka img { max-width: 100%; height: 220px; width: 100%; object-fit: contain;}
        .info { background: rgba(224, 224, 224, 0.8); padding: 10px; margin-top: 10px; border-radius: 15px; color: #333;}
        .nav { margin-bottom: 20px; padding: 10px; background: #eee; }
    </style>
</head>
<body>  
    <div class="nav">
        <h2>Fotografijų portalas</h2>
        <p><i>Autorius: Benas Jakavičius</i></p>
        <hr>
        <strong>Sveiki, <?= htmlspecialchars($_SESSION['vardas']) ?> (<?= htmlspecialchars($_SESSION['kategorija']) ?>)</strong> |
        <a href="index.php">Galerija</a> | 
        <a href="geriausios.php">Geriausios nuotraukos</a> | 
        <?php if($_SESSION['kategorija'] === 'fotografas'): ?>
            <a href="upload.php">Įkelti nuotrauką</a> | 
        <?php endif; ?>
        <?php if($_SESSION['kategorija'] === 'admin'): ?>
            <a href="admin.php">Admin panelė</a> | 
        <?php endif; ?>
        <a href="logout.php">Atsijungti</a>
    </div>
    <?php $kategoriju_filtras = $_GET['kategoriju_filtras'] ?? '';?>
    <h3>Nuotraukų galerija: <?=$kategoriju_filtras?></h3>
    <form method="Get">
        Kategorijos: 
        <select name="kategoriju_filtras" id="kategoriju_filtras">
            <option value="">Visos</option>
            <option value="Gyvūnai">Gyvūnai</option>
            <option value="Žmonės">Žmonės</option>
            <option value="Gamta">Gamta</option>
            <option value="Aplinka">Aplinka</option>
            <option value="Kita">Kita</option>
        </select>
        <button type="submit">Filtruoti</button>
    </form>
    <?php if(!$nuotraukos): ?><p>Kol kas nuotraukų nėra.</p><?php endif; ?>
    <br><br>

    <div class="galerija">
        <?php foreach($nuotraukos as $n): ?>
            <?php 
                $stmt = $conn->prepare("SELECT COUNT(r.id) as balsai FROM nuotraukos_reitingai r WHERE r.nuotraukos_id = ?");
                $stmt->bind_param("i", $n['id']);
                $stmt->execute();
                $balsai = $stmt->get_result()->fetch_assoc()['balsai'];

                $stmt_kom = $conn->prepare("SELECT COUNT(k.id) as komentarai FROM komentarai k JOIN vartotojai v ON k.vartotojo_id = v.id WHERE k.nuotraukos_id = ? AND NOT EXISTS ( SELECT * FROM uzblokavimai WHERE (vardas = v.vardas OR ip = v.ip) )");
                $stmt_kom->bind_param("i", $n['id']);
                $stmt_kom->execute();
                $kom_sk = $stmt_kom->get_result()->fetch_assoc()['komentarai'];

                $stmt2 = $conn->prepare("SELECT id FROM nuotraukos_reitingai WHERE nuotraukos_id = ? AND vartotojo_id = ?");
                $stmt2->bind_param("ii", $n['id'], $_SESSION['id']);
                $stmt2->execute();
                $jau_balsavo = $stmt2->get_result()->fetch_assoc();
            ?>
            <div class="nuotrauka" id="foto-<?= $n['id'] ?>" style="border-radius:<?= $n['kampai'] === 'rounded' ? '25px' : '0px'?>; background-color: <?= $n['fono_spalva']?>; border: <?= $n['remelis'] == 1 ? '4px solid' : '1px solid'?>; border-color: <?= $n['remelio_spalva']?>">
                <img src="<?= htmlspecialchars($n['failas']) ?>" alt="Nuotrauka";"><br><br>
                <div class="info">
                    <b><?= htmlspecialchars($n['pavadinimas']) ?></b>
                    <?php if($_SESSION['kategorija'] === 'admin'): ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Tikrai ištrinti šią nuotrauką ir visus jos komentarus?');">
                        <input type="hidden" name="id" value="<?=$n['id']?>">
                        <button type="submit" name="del_photo">Trinti nuotrauką</button>
                    </form>
                    <?php endif; ?>
                    <br>
                    Kategorija: <?= $n['kategorija']?><br>
                    Autorius: <?= htmlspecialchars($n['vardas']) ?>
                    <?php if($_SESSION['kategorija'] === 'admin'): ?>
                    <div style="display:flex; gap:10px;">
                    <form method="post" onsubmit="return confirm('Tikrai blokuoti vartotoją <?= htmlspecialchars($n['vardas']) ?>?');">
                        <input type="hidden" name="vardas" value="<?=htmlspecialchars($n['vardas']) ?>">
                        <input type="hidden" name="id" value="<?=$n['vartotojo_id'] ?>">
                        <button type="submit" name="ban_name">Blokuoti pagal vardą</button>
                    </form>
                    <form method="post" onsubmit="return confirm('Tikrai blokuoti vartotojo IP');">
                        <input type="hidden" name="ip" value="<?=$n['ip'] ?>">
                        <button type="submit" name="ban_ip">Blokuoti pagal IP</button>
                    </form>
                    </div>
                    <?php else: ?>
                        <br>
                    <?php endif; ?>
                    <?= gautiVartotojoReitingus($conn, $n['vartotojo_id'], $n['v_kategorija']) ?><br><br>
                    <b>Patinka: <?= $balsai ?></b><br>
                    
                    <?php if($_SESSION['kategorija'] === 'vertintojas') { ?>
                        <form method="POST" action="reitinguoti.php#foto-<?= $n['id'] ?>" style="margin-top: 10px;">
                            <input type="hidden" name="nuotraukos_id" value="<?= $n['id'] ?>">
                            <?php if($jau_balsavo): ?>
                                <input type="hidden" name="veiksmas" value="unvote">
                                <button type="submit">Atšaukti</button>
                            <?php else: ?>
                                <input type="hidden" name="veiksmas" value="upvote">
                                <button type="submit">Patinka</button>
                            <?php endif; ?>
                        </form>
                    <?php } else if($_SESSION['kategorija'] === 'fotografas') echo "<br>" ?>

                    <a href="komentarai.php?nuotrauka=<?= $n['id'] ?>">
                        <button type="button">Komentarai (<?= $kom_sk ?>)</button>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>