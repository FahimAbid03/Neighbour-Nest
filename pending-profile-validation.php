<?php
require __DIR__ . "/shared/validation.php";

$errors = [];
$name = test_input($_POST["name"] ?? "");
$building = test_input($_POST["building"] ?? "");

if ($name === "") {
    $errors["name"] = "This field is required.";
} elseif (!preg_match('/^.{3,}$/us', $name)) {
    $errors["name"] = "Enter at least 3 characters.";
}
if ($building === "") {
    $errors["building"] = "This field is required.";
} elseif (!preg_match('/^.{2,}$/us', $building)) {
    $errors["building"] = "Enter at least 2 characters.";
}

send_result($errors);
