<?php
require_once 'config.php';
$error = '';

// Check if a cookie exists to pre-fill the email
$saved_email = isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            // Set Session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Set Cookies (valid for 7 days)
            setcookie("user_email", $user['email'], time() + (86400 * 7), "/");
            setcookie("last_visit", date("Y-m-d H:i:s"), time() + (86400 * 7), "/");
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}
include 'includes/header.php'; 
?>

<h2>Login</h2>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="" onsubmit="return validateLoginForm()">
    <label>Email:</label><br>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($saved_email); ?>" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" id="password" name="password" required><br><br>
    
    <button type="submit" style="padding: 10px 15px; background: #0056b3; color: white; border: none; border-radius: 5px; cursor: pointer;">Login</button>
</form>

<script>
// Client-side JavaScript validation
function validateLoginForm() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (email === "" || password === "") {
        alert("Please fill in both email and password.");
        return false;
    }
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>