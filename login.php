<?php
session_start();
include 'db.php';
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: display.php");
            exit();
        }
    }
    $error = true;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
</head>
<body>
    <?php if ($error): ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php else: ?>
        <form action="" method="post">
            <label>Matric:</label>
            <input type="text" name="matric" required><br><br>

            <label>Password:</label>
            <input type="password" name="password" required><br><br>

            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>