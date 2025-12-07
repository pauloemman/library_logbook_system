<?php
include('../classes/admin.php');
$admin = new Admins();

if (isset($_POST['admin_signup'])) {
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];

    //Validations

    if ($admin_password == '' && $admin_email == '') {
        $response = array(
            'error' => "Email and Password is empty!",
        );
    } else if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
        $response = array(
            'error' => "Email is not valid!",
        );
    } else if ($admin_email == '') {
        $response = array(
            'error' => "Email is empty!",
        );
    } else if ($admin_password == '') {
        $response = array(
            'error' => "Password is empty!",
        );
    } else if (strlen($admin_password) < 8 || !preg_match('/[A-Z]/', $admin_password) || !preg_match('/[0-9]/', $admin_password)) {
        $response = array(
            'error' => "Password must be at least 8 characters long, include at least one uppercase letter and one number.",
        );
    } else {

        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

        $insert = $admin->admin_signup($admin_email, $hashed_password);
        if ($insert === 1) {
            $response = array(
                'success' => "Data has been inserted successfully!",
            );
        } else if($insert === 3) {
            $response = array(
                'error' => "Email already exist",
            );
        }else {
            $response = array(
                'error' => "Database error",
            );
        }
    }

    echo json_encode($response);
    exit;
}