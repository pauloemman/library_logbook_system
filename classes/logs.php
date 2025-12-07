<?php
require_once('connection.php');

class logs extends Dbh
{

    public function viewLogs()
    {
        $conn = $this->connect();
        if (!$conn) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT o.*, u.id_number, u.name
        FROM logbook o
        INNER JOIN student_tb u ON o.s_id = u.s_id
        ORDER BY o.l_id DESC
        LIMIT 30";


        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : null;
    }

    public function viewLogs2()
    {
        $conn = $this->connect();
        if (!$conn) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM student_tb u 
            INNER JOIN logbook o 
            ON o.s_id = u.s_id
            ORDER BY o.date DESC";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }

}
?>