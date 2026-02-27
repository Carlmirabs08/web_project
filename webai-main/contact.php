<?php
include "includes/header.php";

// simple contact form handler (store message or send email as needed)
$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact-name'])) {
    // in a real app you'd validate and send/store the data
    // here we just simulate success
    $messageSent = true;
}
?>

<body>
 <div class="wrapper">
<?php include "includes/nav.php" ?>

    <section class="contact-hero">
        <h1>Get in Touch</h1>
        <p>Have a question or want to work together? Drop me a note below.</p>
    </section>

    <section class="contact-form-section">
        <div class="form-container">
            <?php if ($messageSent): ?>
                <div class="alert success">Thanks for your message! I'll get back to you soon.</div>
            <?php endif; ?>
            <form id="contact-form" method="post" action="contact.php">
                <label for="contact-name">Name</label>
                <input type="text" name="contact-name" id="contact-name" required>

                <label for="contact-email">Email</label>
                <input type="email" name="contact-email" id="contact-email" required>

                <label for="contact-message">Message</label>
                <textarea name="contact-message" id="contact-message" rows="6" required></textarea>

                <button type="submit" class="btn-folders">Send Message</button>
            </form>
        </div>
    </section>

<?php include "includes/footer.php"; ?>

</div>
</body>
</html>