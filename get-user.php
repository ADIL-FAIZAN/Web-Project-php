<?php
session_start();

if (isset($_SESSION['user_email'])) {
    echo json_encode([
        "email" => $_SESSION['user_email']
    ]);
} else {
    echo json_encode([
        "email" => null
    ]);
}
?>