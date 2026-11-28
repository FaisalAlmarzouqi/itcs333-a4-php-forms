<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

// Store form values
$name = '';
$email = '';
$message = '';

$errors = [];

// Check whether the request is POST
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    // Get submitted values safely
    $name = isset($_POST['name']) && is_string($_POST['name'])
        ? $_POST['name'] : '';

    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? $_POST['email'] : '';

    $message = isset($_POST['message']) && is_string($_POST['message'])
        ? $_POST['message'] : '';

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // Validate email
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // If everything is valid, redirect to success page
    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit;
    }
}

// Escape output to prevent XSS
function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
</head>
<body>

    <h1>Contact Us</h1>

    <form method="post" action="index.php">

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= escape($name) ?>"
        >

        <?php if (isset($errors['name'])): ?>
            <p class="error"><?= escape($errors['name']) ?></p>
        <?php endif; ?>

        <br>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= escape($email) ?>"
        >

        <?php if (isset($errors['email'])): ?>
            <p class="error"><?= escape($errors['email']) ?></p>
        <?php endif; ?>

        <br>

        <label for="message">Message</label>
        <textarea
            id="message"
            name="message"
        ><?= escape($message) ?></textarea>

        <?php if (isset($errors['message'])): ?>
            <p class="error"><?= escape($errors['message']) ?></p>
        <?php endif; ?>

        <br>

        <button type="submit">Send</button>

    </form>

</body>
</html>
