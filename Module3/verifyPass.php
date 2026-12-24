<?php

$password = "Arjun@123";

$hashedPassword = "$2y$12$7Y66NHDK8JtTyWa3sf9WxOyBqQ0u9teoYhRur8gOR5Ykr8TuFe2Cu";

// $hashedPassword = password_hash(
//     $password,
//     PASSWORD_DEFAULT
// );

// echo $hashedPassword;


if (password_verify($password, $hashedPassword)) {

    echo "Password Matched";

} else {

    echo "Invalid Password";

}
