<?php
require_once('connection.php');

class Admins extends Dbh
{

    //Singup
    public function admin_signup($email, $hashed_password)
    {

        $search = $this->connect()->prepare('SELECT email FROM admin_tb WHERE email = ?');

        $search->bind_param('s', $email);
        $search->execute();
        $search->store_result();
        if ($search->num_rows > 0) {
            return 3; //true
        }

        $stmt = $this->connect()->prepare('INSERT INTO admin_tb (email, password, a_date_created) VALUES (?,?, NOW())');

        $stmt->bind_param('ss', $email, $hashed_password);
        $result = $stmt->execute();

        if ($result) {
            return 1; //true
        } else {
            return 2; //error
        }

        return $result;
    }

    //Login
    public function admin_login($admin_login_email, $admin_login_password)
    {
        session_start();

        $stmt = $this->connect()->prepare("SELECT a_id, email, password FROM admin_tb WHERE email = ?");
        $stmt->bind_param('s', $admin_login_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $hashed_password = $row['password'];

                if (password_verify($admin_login_password, $hashed_password)) {
                    $_SESSION['a_id'] = $row['a_id'];
                    $_SESSION['email'] = $row['email'];

                    $redirect = '../public/admin/home.php';

                    return $redirect;
                } else {
                    return 9; //db is error
                }
            }
        } else {
            return 8; // user not found
        }
    }

    //view all studentss
    public function viewStudents()
    {
        $conn = $this->connect();
        if (!$conn) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM student_tb";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        // No bind_param because there are no parameters
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }

    //delete student
    public function deleteStudent($id)
    {
        $conn = $this->connect();
        $stmt = $conn->prepare("DELETE FROM student_tb WHERE s_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

}
?>