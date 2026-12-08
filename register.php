<?php
require_once 'config.php';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    // Server-side validation
    if (empty($name) || empty($email) || empty($_POST['password'])) {
        $error = "All fields are required.";
    } else {
        $sql = "INSERT INTO Users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: Email might already be registered.";
        }
    }
}
include 'includes/header.php'; 
?>

<h2>Register</h2>
<?php 
if ($error) echo "<p style='color:red;'>$error</p>"; 
if ($success) echo "<p style='color:green;'>$success</p>"; 
?>

<form method="POST" action="">
    <label>Full Name:</label><br>
    <input type="text" name="name" required><br><br>
    
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    
    <label>Password:</label><br>
    <input type="password" name="password" required minlength="6"><br><br>
    
    <label>I want to:</label><br>
    <select name="role">
        <option value="consumer">Hire Services (Consumer)</option>
        <option value="provider">Offer Services (Provider)</option>
    </select><br><br>
    
    <button type="submit">Register</button>
</form>

<?php include 'includes/footer.php'; ?>