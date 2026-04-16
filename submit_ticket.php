<?php
// DB Connection
$host     = "localhost";
$username = "root";
$password = "Ujjwal@1";
$database = "tickets_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$name        = $_POST['name'] ?? '';
$email       = $_POST['email'] ?? '';
$issue_title = $_POST['issue-title'] ?? '';
$issue       = $_POST['issue'] ?? '';

// Validation
if (empty($name) || empty($email) || empty($issue_title) || empty($issue)) {
    die("Error: All fields are required!");
}

//  API CALL USING cURL
$url = "https://jsonplaceholder.typicode.com/posts";

$data = json_encode([
    "title" => $issue_title,
    "body"  => $issue
]);

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);

// Check API result
if (curl_errno($ch)) {
    $api_status = "FAILED";
} else {
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $api_status = ($http_code == 201) ? "SUCCESS" : "FAILED";
}


// ✅ SAVE TO DB (ALWAYS)
$sql = "INSERT INTO tickets (name, email, issue_title, issue, api_status) VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $issue_title, $issue, $api_status);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
</head>
<body>

<h2>✅ Ticket Submitted</h2>
<p>API Status: <?php echo $api_status; ?></p>
<p>Redirecting in 3 seconds...</p>

<script>
setTimeout(() => {
    window.location.href = "index.php";
}, 3000);
</script>

</body>
</html>