<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original_matric = $_POST['original_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $original_matric);
    $stmt->execute();
    $stmt->close();

    header("Location: display.php");
    exit();
}

$matric = $_GET['matric'];
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form action="" method="post">
        <input type="hidden" name="original_matric" value="<?php echo $user['matric']; ?>">

        <label>Matric</label>
        <input type="text" name="matric" value="<?php echo $user['matric']; ?>" required><br><br>

        <label>Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>

        <label>Access Level</label>
        <input type="text" name="role" value="<?php echo $user['role']; ?>" required><br><br>

        <button type="submit">Update</button>
        <a href="display.php">Cancel</a>
    </form>
</body>
</html>