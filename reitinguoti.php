<?php
require 'db.php';
if (!isset($_SESSION['id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuotraukos_id = (int)$_POST['nuotraukos_id'];
    $vartotojo_id = (int)$_SESSION['id'];
    $veiksmas = $_POST['veiksmas'] ?? 'upvote';

    $stmt = $conn->prepare("SELECT id FROM nuotraukos_reitingai WHERE nuotraukos_id = ? AND vartotojo_id = ?");
    $stmt->bind_param("ii", $nuotraukos_id, $vartotojo_id);
    $stmt->execute();
    $jau_balsavo = $stmt->get_result()->fetch_assoc();

    if ($veiksmas === 'upvote' && !$jau_balsavo) {
        $stmt = $conn->prepare("INSERT INTO nuotraukos_reitingai (nuotraukos_id, vartotojo_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $nuotraukos_id, $vartotojo_id);
        $stmt->execute();
    } elseif ($veiksmas === 'unvote' && $jau_balsavo) {
        $stmt = $conn->prepare("DELETE FROM nuotraukos_reitingai WHERE nuotraukos_id = ? AND vartotojo_id = ?");
        $stmt->bind_param("ii", $nuotraukos_id, $vartotojo_id);
        $stmt->execute();
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>