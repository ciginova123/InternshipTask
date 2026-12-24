<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(($_POST['name']));
    $email = trim(($_POST['email']));
    $subject = trim(($_POST['subject']));
    $message = trim(($_POST['message']));

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo "All feilds are Required";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid Email";
    }else{
        echo "<h3>Message Submitted Successfully....!</h3><br><br>";

        echo "Name: ". $name."<br>";
        echo "Email: ". $email."<br>";
        echo "Subject: ". $subject. "<br>";
        echo "Message: ". $message."<br>";
    }

}
?>