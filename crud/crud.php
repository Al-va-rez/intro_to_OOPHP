<?php
    class Database {
        protected $pdo;

        public function __construct() {
            $host = "localhost";
            $db   = "alvarez";
            $user = "root";
            $pass = "";
            $dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            try {
                $this->pdo = new PDO($dsn, $user, $pass);
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("DB Connection failed: " . $e->getMessage());
            }
        }


        // CREATE
        public function create($table, $data) {
            $fields = implode(", ", array_keys($data));
            $placeholders = ":" . implode(", :", array_keys($data));
            $sql = "INSERT INTO $table ($fields) VALUES ($placeholders)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($data);
        }


        // READ
        public function read($table, $where = "", $params = []) {
            $sql = "SELECT * FROM $table $where";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }


        // UPDATE
        public function update($table, $data, $where, $params) {
            $setPart = "";
            foreach ($data as $key => $val) {
                $setPart .= "$key = :$key, ";
            }
            $setPart = rtrim($setPart, ", ");
            $sql = "UPDATE $table SET $setPart WHERE $where";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute(array_merge($data, $params));
        }


        // DELETE
        public function delete($table, $where, $params) {
            $sql = "DELETE FROM $table WHERE $where";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        }
    }


    // Student Class
    class Student extends Database {
        public function __construct() {
            parent::__construct();
        }
    }


    // Attendance Class
    class Attendance extends Database {
        public function __construct() {
            parent::__construct();
        }
    }

    
    // HANDLE FORMS
    $studentObj = new Student();
    $attendanceObj = new Attendance();

    // Add / Update Student
    if (isset($_POST['add_student'])) {
        if (!empty($_POST['student_id_hidden'])) {
            // Update existing student
            $studentObj->update("students", [
                "student_id" => $_POST['idNum'],
                "name" => $_POST['studentName'],
                "email" => $_POST['studentEmail']
            ], "id = :id", ["id" => $_POST['student_id_hidden']]);
        } else {
            // Insert new student
            $studentObj->create("students", [
                "student_id" => $_POST['idNum'],
                "name" => $_POST['studentName'],
                "email" => $_POST['studentEmail']
            ]);
        }
        header("Location: index.php");
        exit;
    }

    // Add / Update Attendance
    if (isset($_POST['add_attendance'])) {
        if (!empty($_POST['attendance_id_hidden'])) {
            // Update existing record
            $attendanceObj->update("attendance", [
                "student_id" => $_POST['student_id'],
                "name" => $_POST['studentName'],
                "date" => $_POST['date'],
                "status" => $_POST['status']
            ], "id = :id", ["id" => $_POST['attendance_id_hidden']]);
        } else {
            // Insert new record
            $attendanceObj->create("attendance", [
                "student_id" => $_POST['student_id'],
                "name" => $_POST['studentName'],
                "date" => $_POST['date'],
                "status" => $_POST['status']
            ]);
        }
        header("Location: index.php");
        exit;
    }


    // Delete Student
    if (isset($_GET['delete_student'])) {
        $studentObj->delete("students", "id = :id", ["id" => $_GET['delete_student']]);
        header("Location: index.php");
        exit;
    }


    // Delete Attendance
    if (isset($_GET['delete_attendance'])) {
        $attendanceObj->delete("attendance", "id = :id", ["id" => $_GET['delete_attendance']]);
        header("Location: index.php");
        exit;
    }


    // Fetch all records
    $students = $studentObj->read("students ORDER BY id");
    $attendance = $attendanceObj->read("attendance ORDER BY date DESC");


    // For editing
    $editStudent = null;
    $editAttendance = null;
    if (isset($_GET['edit_student'])) {
        $res = $studentObj->read("students", "WHERE id = :id", ["id" => $_GET['edit_student']]);
        $editStudent = $res[0] ?? null;
    }
    if (isset($_GET['edit_attendance'])) {
        $res = $attendanceObj->read("attendance", "WHERE id = :id", ["id" => $_GET['edit_attendance']]);
        $editAttendance = $res[0] ?? null;
    }
?>