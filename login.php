<?php
session_start();

$serverName = "DESKTOP-I91AL0O\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "SOFTENG",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

$username = $_POST['username'];
$password = $_POST['password'];

// Prepared statement to prevent SQL injection
$sql = "SELECT * FROM Users WHERE Username = ? AND Password = ?";
$params = array($username, $password);
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt && sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    // ✅ Account found
    $_SESSION['username'] = $username;
    header("Location: GenTrisBest_Dashboard.html");
    exit();
} else {
    // ❌ Invalid account
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login Failed</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        <main class="card login-card p-4 border-0 mx-auto mt-5" style="max-width:420px;">
            <div class="text-center mb-4">
                <h1 class="h4 mb-2 fw-bold text-danger">Login Failed</h1>
                <p class="text-muted small">Please check your credentials and try again.</p>
            </div>
            <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <span class="small">Invalid account. Username or password is incorrect.</span>
            </div>
            <div class="text-center mt-3">
                <a href="GenTrisBest_Login.html" class="btn btn-danger w-100 fw-semibold shadow-sm">Back to Login</a>
            </div>
        </main>
    </body>
    </html>';
}

sqlsrv_close($conn);
?>
