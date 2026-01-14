<?php
$to = "akintolaolakunle@yahoo.com";
$subject = "New Form Message";
$message = $_POST['message'];
$headers = "From: ".$_POST['email'];
mail($to, $subject, $message, $headers);
?>