<?php
// Start session to display messages
session_start();

// Database connection parameters
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "if0_39923297_fgbgf";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname,3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $college_id = trim($_POST['college_id']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($full_name) || empty($college_id) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: registration.html");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: registration.html");
        exit();
    }

    // Check if email or college ID already exists
    $stmt = $conn->prepare("SELECT id FROM registered WHERE email = ? OR college_id = ?");
    $stmt->bind_param("ss", $email, $college_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Email or College ID already registered";
        $stmt->close();
        header("Location: registration.html");
        exit();
    }
    $stmt->close();

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $stmt = $conn->prepare("INSERT INTO registered (full_name, college_id, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $college_id, $email, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: index.html");
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: registration.html");
    }

    $stmt->close();
}

$conn->close();
?>
<?php
/*
require_once 'vendor/autoload.php';

// init configuration
$clientID = '285362077947-japuilfkkda0o74uka51tt9i2i93lhb5.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://safeshe.gt.tc/index.html';

// create Client Request to access Google API
$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

// authenticate code from Google OAuth Flow
if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    // get profile info
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();
    $email =  $google_account_info->email;
    $name =  $google_account_info->name;

    // now you can use this profile info to create account in your website and make user logged in.
} else {
    echo "<a href='".$client->createAuthUrl()."'>Google Login</a>";
}
*/
?>