<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');

    $logData = "Email: $email, Password: $password\n";

    file_put_contents('login_logs.txt', $logData, FILE_APPEND | LOCK_EX);

    $to = 'destination@example.com';
    $subject = 'Nouveau login enregistré';
    $message = "Un nouvel utilisateur s'est connecté avec l'email : $email.";
    $headers = 'From: webmaster@example.com' . "\r\n" .
        'Reply-To: webmaster@example.com' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    mail($to, $subject, $message, $headers);

    include 'success.html';
}
?>
