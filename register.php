<?php
session_start();
include "db.php"; // PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if all fields exist
    if (isset($_POST['student_id'], $_POST['full_name'], $_POST['password'])) {
        $student_id = trim($_POST['student_id']);
        $user_name = trim($_POST['user_name']);
        $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO students (student_id, user_name, password_hash) VALUES (:student_id, :user_name, :password_hash)");
            $stmt->execute([
                ':student_id' => $student_id,
                ':user_name' => $user_name,
                ':password_hash' => $password_hash
            ]);

            header("Location: login.php");
            exit();
        } catch (PDOException $e) {
            echo "Registration failed: " . $e->getMessage();    #dta sanga interact gareko part ma try catch laune
        }
    } else {
        echo "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
<h2>Register Student</h2>

<form method="post" action="">
    Student ID: <input type="text" name="student_id" required><br><br>
    User_Name: <input type="text" name="user_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>
