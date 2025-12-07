<?php
include('../classes/admin.php');
$admin = new Admins();

header('Content-Type: application/json');

if (isset($_POST['s_id'])) {
    $s_id = intval($_POST['s_id']);

    if ($s_id <= 0) {
        $response = [
            'error' => 'Invalid student ID.'
        ];
    } else {
        $deleted = $admin->deleteStudent($s_id);

        if ($deleted) {
            $response = [
                'success' => 'Student has been deleted successfully!'
            ];
        } else {
            $response = [
                'error' => 'Failed to delete student. Database error.'
            ];
        }
    }
} else {
    $response = [
        'error' => 'No student selected.'
    ];
}

echo json_encode($response);
exit;
?>