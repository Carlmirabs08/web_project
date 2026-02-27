<?php
session_start();

// if already logged in, go to account
if (isset($_SESSION['user'])) {
    header('Location: account.php');
    exit;
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    // simple check against user in session (set by signup)
    if (isset($_SESSION['user']) && 
        $_SESSION['user']['email'] === $email &&
        $_SESSION['user']['password'] === $password) {
        header('Location: account.php');
        exit;
    } else {
        $loginError = 'Invalid email or password';
    }
}

include "includes/header.php";
?>

<body>
<div class="wrapper">
    <?php include "includes/nav.php" ?>

    <section class="auth-page">
        <div class="form-container">
            <h2>Login</h2>
            <?php if ($loginError): ?>
                <div class="alert error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>
            <form method="post" action="login.php">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" class="btn-folders">Login</button>
            </form>
            <p class="small-text">Don't have an account? <a href="signup.php">Sign up</a></p>
        </div>
    </section>

    <?php include "includes/footer.php" ?>
</div>
</body>
</html>