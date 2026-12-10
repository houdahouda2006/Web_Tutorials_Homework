<?php
session_start();

// Check if the user is authenticated
if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role'])) {

    header("Location: login.php");
    exit();
}

// Check if the user is a professor
if ($_SESSION['role'] !== 'Professor') {

    echo "Access Denied: Only professors can access this page.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

<h2>Welcome to the Professor Session Management Page</h2>
<p>You are authorized to access this page.</p>

</body>
</html>