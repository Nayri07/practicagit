<?php
/**
 * API simple que retorna un missatge JSON
 *
 * @author Alumne
 * @version 1.0
 */

header('Content-Type: application/json');

$response = [
    "status" => "ok",
    "missatge" => "Hola des de l'API PHP"
];

echo json_encode($response);
?>
