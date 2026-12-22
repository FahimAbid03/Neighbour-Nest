<?php
require __DIR__ . "/shared/validation.php";

$errors = [];
$email = test_input($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
if (!is_string($password)) {
    $errors["password"] = "Invalid input.";
    $password = "";
}

if ($email === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}
if (trim($password) === "") {
    $errors["password"] = "Password is required.";
} elseif (!preg_match('/^.{8,}$/us', $password)) {
    $errors["password"] = "Password must be at least 8 characters.";
}

send_result($errors);
