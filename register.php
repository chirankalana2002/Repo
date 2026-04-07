<?php
include "db.php";

$message = ""; // store success or error message

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if(mysqli_query($conn, $sql)){
        $message = "Registered Successfully!";
    } else {
        $message = "Error: Could not register!";
    }
}
?>

<!-- Show message -->
<?php if($message != ""): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<!-- Registration form -->
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="register">Register</button>
</form>