<?php
include('../classes/client.php');
$clients = new Users();

if (isset($_POST['signup'])) {

    $id_number = $_POST['id_number'];
    $email = $_POST['email'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $course = $_POST['course'];

    // VALIDATIONS
    if ($id_number == '' && $email == '' && $name == '' && $password == '' && $course == '') {
        $response = array('error' => "All fields are empty!");
    } else if ($id_number == '') {
        $response = array('error' => "ID number is empty!");
    } else if ($email == '') {
        $response = array('error' => "Email is empty!");
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response = array('error' => "Invalid email format!");
    } else if ($name == '') {
        $response = array('error' => "Name is empty!");
    } else if ($password == '') {
        $response = array('error' => "Password is empty!");
    } else if ($course == '') {
        $response = array('error' => "Course is empty!");
    } else if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $response = array(
            'error' => "Password must be at least 8 characters long, include 1 uppercase letter and 1 number."
        );
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert = $clients->signup($id_number, $email, $name, $hashed_password, $course);

        if ($insert === 1) {
            $response = array('success' => "Account created successfully!");
        } else if ($insert === 3) {
            $response = array('error' => "ID number already exists!");
        } else if ($insert === 4) {
            $response = array('error' => "Email already exists!");
        } else {
            $response = array('error' => "Database error.");
        }
    }

    echo json_encode($response);
    exit;
}
?>