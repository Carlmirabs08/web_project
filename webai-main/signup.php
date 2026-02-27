<?php
session_start();

// if already have user, redirect to account
if (isset($_SESSION['user'])) {
    header('Location: account.php');
    exit;
}

$signupError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name && $email && $password) {
        $_SESSION['user'] = [
            'name' => $name,
            'role' => $role ?: 'Member',
            'email' => $email,
            'password' => $password
        ];
        header('Location: account.php');
        exit;
    } else {
        $signupError = 'Please fill in all fields';
    }
}

include "includes/header.php";
?>

<body>
<div class="wrapper">
    <?php include "includes/nav.php" ?>

    <section class="auth-page">
        <div class="form-container">
            <h2>Sign Up</h2>
            <?php if ($signupError): ?>
                <div class="alert error"><?php echo htmlspecialchars($signupError); ?></div>
            <?php endif; ?>
            <form method="post" action="signup.php">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required>
                <label for="role">Role</label>
                <input type="text" name="role" id="role">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                <button type="submit" class="btn-folders">Create account</button>
            </form>
            <p class="small-text">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </section>

    <?php include "includes/footer.php" ?>
</div>
</body>
</html>