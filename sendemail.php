<?php
    $to      = 'pieter.j.vandenberge@gmail.com';
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $headers = 'From: ' . $_POST['name'] . "\r\n" .
                 'Reply-To: ' . $_POST['email'] . "\r\n";

    mail($to, $subject, $message, $headers);
?>