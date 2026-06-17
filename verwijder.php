<?php
session_start();
include "include/function.php";
StartConnection("eindopdracht");

if(isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];

    $data = ExecuteSelectQuerySafe("SELECT * FROM klanten WHERE id = ?", [$id]);

    if(!empty($data)) {

        $verwijderde_data = $data[0];

        ExecuteQuerySafe("DELETE FROM klanten WHERE id = ?", [$id]);

        $gebruiker = $_SERVER['REMOTE_ADDR'] ?? 'onbekend';
        $tijd = date('Y-m-d H:i:s');

        $log = "[$tijd] Verwijderd door: $gebruiker - ID: $id - Naam: " . $verwijderde_data['naam'] . "\n";

        file_put_contents("verwijder_log.txt", $log, FILE_APPEND);
    }
}

header("Location: bekijk.php");
exit();
?>


