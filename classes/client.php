<?php
require_once('connection.php');


class Users extends Dbh
{

    //Singup
    public function signup($id_number, $email, $name, $hashed_password, $course)
    {
        $search_id = $this->connect()->prepare("SELECT id_number FROM student_tb WHERE id_number = ?");
        $search_id->bind_param("s", $id_number);
        $search_id->execute();
        $search_id->store_result();

        if ($search_id->num_rows > 0) {
            return 3;
        }

        $search_email = $this->connect()->prepare("SELECT email FROM student_tb WHERE email = ?");
        $search_email->bind_param("s", $email);
        $search_email->execute();
        $search_email->store_result();

        if ($search_email->num_rows > 0) {
            return 4;
        }

        $stmt = $this->connect()->prepare("
        INSERT INTO student_tb (id_number, email, name, password, course, s_date_created) 
        VALUES (?,?,?,?,?, NOW())
    ");

        $stmt->bind_param("sssss", $id_number, $email, $name, $hashed_password, $course);
        $result = $stmt->execute();

        if ($result) {
            return 1;
        } else {
            return 2;
        }

        return $result;
    }

    //Login
    public function login($email, $password)
    {
        session_start();

        $stmt = $this->connect()->prepare("SELECT s_id, email, name, password FROM student_tb WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $hashed_password = $row['password'];

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['s_id'] = $row['s_id'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['name'] = $row['name'];

                    $redirect = '../public/user/home.php';
                    return $redirect;
                } else {
                    return 9; // wrong password
                }
            }
        } else {
            return 8; // email not found
        }
    }

    //Tme_in
    public function timeIn($id_number, $password)
    {
        session_start();

        $search = $this->connect()->prepare("SELECT s_id, password FROM student_tb WHERE id_number = ?");
        $search->bind_param("s", $id_number);
        $search->execute();
        $search->store_result();

        if ($search->num_rows == 0) {
            return 3;
        }

        $search->bind_result($s_id, $hashed_pass);
        $search->fetch();

        if (password_verify($password, $hashed_pass)) {
            $_SESSION['s_id'] = $s_id;
            $_SESSION['id_number'] = $id_number;

            $stmt = $this->connect()->prepare("INSERT INTO logbook (s_id, time_in, date) VALUES (?, NOW(), CURDATE())");
            $stmt->bind_param("i", $s_id);
            $result = $stmt->execute();

            if ($result) {
                return 1;
            } else {
                return 2;
            }
        } else {
            return 4;
        }
    }

    //Time_out
    public function timeOut($id_number, $password)
    {
        session_start();

        $search = $this->connect()->prepare("SELECT s_id, password FROM student_tb WHERE id_number = ?");
        $search->bind_param("s", $id_number);
        $search->execute();
        $search->store_result();

        if ($search->num_rows == 0) {
            return 3;
        }

        $search->bind_result($s_id, $hashed_pass);
        $search->fetch();

        if (password_verify($password, $hashed_pass)) {
            $_SESSION['s_id'] = $s_id;
            $_SESSION['id_number'] = $id_number;

            $stmt = $this->connect()->prepare("UPDATE logbook SET time_out = NOW() WHERE s_id = ? AND date = CURDATE() AND time_out IS NULL
        ");
            $stmt->bind_param("i", $s_id);
            $result = $stmt->execute();

            if ($result) {
                return 1;
            } else {
                return 2;
            }
        } else {
            return 4;
        }
    }

    //view user logs
    public function userLogs($id)
    {
        $conn = $this->connect();
        if (!$conn) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM student_tb u INNER JOIN logbook o ON o.s_id = u.s_id WHERE u.s_id = ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }

    //get user info
    public function getUserInfo($id)
    {
        $conn = $this->connect();

        $sql = "SELECT * FROM student_tb WHERE s_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    //update user profile
    public function updateStudentProfile($s_id, $name, $course, $hashedPassword = null)
    {
        $conn = $this->connect();

        // First update name and course
        $stmt = $conn->prepare("UPDATE student_tb SET name = ?, course = ? WHERE s_id = ?");
        $stmt->bind_param("ssi", $name, $course, $s_id);
        $stmt->execute();

        // If a new password is provided, update it
        if (!empty($hashedPassword)) {
            $stmt = $conn->prepare("UPDATE student_tb SET password = ? WHERE s_id = ?");
            $stmt->bind_param("si", $hashedPassword, $s_id);
            $stmt->execute();
        }

        return true; // Return true if updates executed (you could add checks with affected_rows if desired)
    }



}
?>