<?php

// 1. Connect to the attendance database

$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Database connection failed");
}

// 2. Extract username and password

$username = $_POST['username'];
$password = $_POST['password'];

// 3. Search for the corresponding user

$sql = "SELECT * FROM user_account WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

// 4. Verify the submitted password

if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password_hash'])) {

        // 5. Start a PHP session

        session_start();

        // Regenerate session ID

        session_regenerate_id(true);

        // Store user information in session variables

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect according to user role

        if ($user['role'] == 'Student') {

            header("Location: student.php");

        } elseif ($user['role'] == 'Professor') {

            header("Location: professor.php");

        } elseif ($user['role'] == 'Administrator') {

            header("Location: admin.php");

        } else {

            echo "Unknown user role.";

        }

        exit();

    } else {

        echo "Incorrect password.";

    }

} else {

    echo "Username not found.";

}

$stmt->close();
$conn->close();

?>