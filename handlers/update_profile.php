<?php
include(__DIR__ . '/../classes/client.php'); // adjust path if needed
$update = new Users();

if (isset($_POST['update_profile'])) {
    $s_id = filter_var($_POST['s_id'], FILTER_SANITIZE_NUMBER_INT);
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $password = trim($_POST['password']); // optional

    if (empty($name) || empty($course)) {
        echo json_encode(['error' => 'Name and course cannot be empty']);
        exit;
    }

    // If password is provided, hash it; else leave as null
    $hashedPassword = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

    $result = $update->updateStudentProfile($s_id, $name, $course, $hashedPassword);

    if ($result) {
        $response = ['success' => "Profile updated successfully"];
    } else {
        $response = ['error' => "An error occurred while updating"];
    }

    echo json_encode($response);
    exit;
}
?>