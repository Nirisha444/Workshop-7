<?php
session_start();
include "db.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_id'], $_POST['password'])) {
        $student_id = trim($_POST['student_id']);
        $password = $_POST['password'];

        try {
            // Select user by student_id
            $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :student_id");
            $stmt->execute([':student_id' => $student_id]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = $student_id;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid student ID or password!";    
            }
        } catch (PDOException $e) {
            echo "Login failed: " . $e->getMessage();
        }
    } else {
        $error = "Please enter both Student ID and password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
</head>
<body>
<h2>Login</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post" action="">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
</body>
</html>
