<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['order_data'] = [
        'fullname' => $_POST['fullname'],
        'email'    => $_POST['email'],
        'phone'    => $_POST['phone'],
        'address'  => $_POST['address'],
        'payment'  => $_POST['payment']
    ];
    echo 'saved';
}
?>
