<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "ima.romania.office@gmail.com";
    $subject = "New Membership Application - International Masterchef Academy";

    $message = "";

    foreach ($_POST as $key => $value) {
        $message .= $key . ": " . $value . "\n";
    }

    $headers = "From: no-reply@internationalmasterchef.page.gd\r\n";
    $headers .= "Reply-To: " . $_POST["Email"] . "\r\n";

    if(mail($to, $subject, $message, $headers)){

        header("Location: thank-you.html");
        exit();

    } else {

        echo "Mail could not be sent.";

    }

}

?>