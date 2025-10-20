<?php
include 'config.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $query = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    if ($query) {
        header("Location: login.php");
    } else {
        $error = "Gagal mendaftar! Username mungkin sudah digunakan.";
    }
}
include 'includes/header.php';
?>
<div class='form-container'>
    <h2>Daftar Akun</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method='POST'>
        <input type='text' name='username' placeholder='Username' required><br>
        <input type='password' name='password' placeholder='Password' required><br>
        <button type='submit' name='register'>Daftar</button>
        <p>Sudah punya akun? <a href='login.php'>Login</a></p>
    </form>
</div>
<?php include 'includes/footer.php'; ?>