<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/header.php';
?>
<div class='dashboard'>
    <h1>Selamat datang, <?php echo $_SESSION['username']; ?> 👋</h1>
    <p>Ini adalah halaman dashboard Anda.</p>
    <a href='logout.php' class='btn-logout'>Logout</a>
</div>
<?php include 'includes/footer.php'; ?>