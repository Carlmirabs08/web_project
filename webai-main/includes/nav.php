<?php
if (!isset($_SESSION)) session_start();
$userName = 'LOGIN';
if (isset($_SESSION['user']) && isset($_SESSION['user']['name'])) {
    $name = $_SESSION['user']['name'];
    $userName = explode(' ', $name)[0]; // first name only
}
?>

<div class="navbar">
    <div class="logo">PF</div>

    <div class="nav-links">
        <li><a href="index.php">HOME</a></li>
        <li><a href="folders.php">FOLDERS</a></li>
        <li><a href="about.php">ABOUT</a></li>
        <li><a href="contact.php">CONTACT</a></li>
        <li><a href="more.php">MORE</a></li>
    </div>

    <?php if (isset($_SESSION['user'])): ?>
        <a id="me" href="account.php" class="account-btn"><?php echo htmlspecialchars($userName); ?></a>
    <?php else: ?>
        <a id="me" href="login.php" class="account-btn">LOGIN</a>
    <?php endif; ?>
</div>