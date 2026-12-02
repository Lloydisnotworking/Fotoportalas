<?php
session_start();

$server = "localhost";
$db = "fotografiju_portalas";
$user = "root";
$password = "";

$conn = mysqli_connect($server, $user, $password, $db);

if (!$conn) { 
    die("Negaliu prisijungti prie MySQL: " . mysqli_connect_error()); 
}
mysqli_set_charset($conn, "utf8mb4");

//Reitingai vartotojo
function gautiVartotojoReitingus($conn, $vartotojo_id, $v_kategorija) {
    if($v_kategorija === 'fotografas'){
        $stmt1 = $conn->prepare("SELECT COUNT(id) as kiekis FROM nuotraukos WHERE vartotojo_id = ?");
        $stmt1->bind_param("i", $vartotojo_id);
        $stmt1->execute();
        $nuotraukos = $stmt1->get_result()->fetch_assoc()['kiekis'];

        if ($nuotraukos >= 10) {
            $prof = "<span style='background: #f1c40f; color: #000; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Profesionalas</span>";
        } elseif ($nuotraukos >= 3) {
            $prof = "<span style='background: #3498db; color: #fff; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Fotografas</span>";
        } else {
            $prof = "<span style='background: #95a5a6; color: #fff; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Naujokas</span>";
        }
    }

    $stmt2 = $conn->prepare("SELECT COUNT(id) as kiekis FROM komentarai WHERE vartotojo_id = ?");
    $stmt2->bind_param("i", $vartotojo_id);
    $stmt2->execute();
    $komentarai = $stmt2->get_result()->fetch_assoc()['kiekis'];

    if ($komentarai >= 15) {
        $akt = "<span style='background: #e67e22; color: #fff; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Aktyvus</span>";
    } elseif ($komentarai >= 5) {
        $akt = "<span style='background: #9b59b6; color: #fff; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Komentuotojas</span>";
    } else {
        $akt = "<span style='background: #bdc3c7; color: #000; padding: 2px 6px; border-radius: 3px; font-size: 12px;'>Stebėtojas</span>";
    }

    if($v_kategorija === 'fotografas'){
        return $akt . ' ' . $prof;
    }
    return $akt;
}

function arBlokuotas($conn, $v_vardas, $v_ip){
    $sql = "SELECT * FROM uzblokavimai WHERE (vardas = ? OR ip = ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $v_vardas, $v_ip);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->fetch_assoc()) {
        return true;
    }
    return false;
}
?>