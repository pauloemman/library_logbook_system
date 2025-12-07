<?php
include('../classes/admin.php');
$admin = new Admins();

if (isset($_POST['admin_login'])) {
    $admin_login_email = $_POST['admin_login_email'];
    $admin_login_password = $_POST['admin_login_password'];

    //Validations
    if ($admin_login_password == '' && $admin_login_email == '') {
        $response = array(
            'error' => "Email and Password is empty!",
        );
    } else if (!filter_var($admin_login_email, FILTER_VALIDATE_EMAIL)) {
        $response = array(
            'error' => "Email is not valid!",
        );
    } else if ($admin_login_email == '') {
        $response = array(
            'error' => "Email is empty!",
        );
    } else if ($admin_login_password == '') {
        $response = array(
            'error' => "Password is empty!",
        );
    } else if (strlen($admin_login_password) < 8 || !preg_match('/[A-Z]/', $admin_login_password) || !preg_match('/[0-9]/', $admin_login_password)) {
        $response = array(
            'error' => "Password must be at least 8 characters long, include at least one uppercase letter and one number.",
        );
    } else {
        $login = $admin->admin_login($admin_login_email, $admin_login_password);

        if ($login == 9) {
            $response = array(
                'error' => "Database error!",
            );
        } else if ($login === 8) {
            $response = array(
                'error' => "User not found",
            );
        } else {
            $response = array(
                'redirect' => $login
            );
        }
    }

    echo json_encode($response);
    exit;
}