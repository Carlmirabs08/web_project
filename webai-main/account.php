<?php
session_start();

// simple user store in session for demo
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'name'   => 'John Doe',
        'role'   => 'Frontend Developer',
        'avatar' => 'https://via.placeholder.com/120'
    ];
}

// logout handling
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $_SESSION['user']['name'] = trim($_POST['name']);
    $_SESSION['user']['role'] = trim($_POST['role']);
    header('Location: account.php');
    exit;
}

$user = $_SESSION['user'];
// compute initials for display
function initials($name) {
    $parts = preg_split('/\s+/', trim($name));
    $letters = '';
    foreach ($parts as $p) {
        if ($p !== '' && strlen($letters) < 2) {
            $letters .= strtoupper($p[0]);
        }
    }
    return $letters;
}

include "includes/header.php"; ?>

<body>

 <div class="wrapper">
     <?php include "includes/nav.php"; ?>

     <section class="account-page">
         <div class="account-card">
            <?php if (isset($_GET['edit'])): ?>
                <form method="post" class="profile-form">
                    <div class="avatar avatar-initials">
                        <?php echo initials($user['name']); ?>
                    </div>
                    <label>Name<br><input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>"></label>
                    <label>Role<br><input type="text" name="role" value="<?php echo htmlspecialchars($user['role']); ?>"></label>
                    <div class="actions">
                        <button type="submit" class="btn-folders">Save</button>
                        <a href="account.php" class="btn-folders">Cancel</a>
                    </div>
                </form>
            <?php else: ?>
                <div class="avatar avatar-initials">
                    <?php echo initials($user['name']); ?>
                </div>
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="role"><?php echo htmlspecialchars($user['role']); ?></p>
                <div class="actions">
                    <a href="account.php?edit=1" class="btn-folders">Edit Profile</a>
                    <a href="account.php?logout=1" class="btn-folders">Log Out</a>
                </div>
            <?php endif; ?>
         </div>
     </section>

     <?php include "includes/footer.php"; ?>
 </div>

</body>
</html>