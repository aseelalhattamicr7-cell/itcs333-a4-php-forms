<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';


function escape_output(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


$values = [
    'name' => '',
    'email' => '',
    'message' => ''
];


$errors = [];


if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    
    foreach ($values as $field => $default) {
        $submitted = $_POST[$field] ?? '';

        $values[$field] = is_string($submitted)
            ? $submitted
            : '';
    }

    
    if (!validate_required($values['name'])) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    
    if (!validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    
    if (!validate_required($values['message'])) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    
    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
</head>
<body>

    <h1>Contact Us</h1>

    <form method="post" action="index.php">

        <!-- Name field -->
        <div>
            <label for="name">Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= escape_output($values['name']) ?>"
            >

            <?php if (isset($errors['name'])): ?>
                <p class="error" role="alert">
                    <?= escape_output($errors['name']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Email field -->
        <div>
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= escape_output($values['email']) ?>"
            >

            <?php if (isset($errors['email'])): ?>
                <p class="error" role="alert">
                    <?= escape_output($errors['email']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Message field -->
        <div>
            <label for="message">Message</label>

            <textarea
                id="message"
                name="message"
            ><?= escape_output($values['message']) ?></textarea>

            <?php if (isset($errors['message'])): ?>
                <p class="error" role="alert">
                    <?= escape_output($errors['message']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Submit button -->
        <button type="submit">Send</button>

    </form>

</body>
</html>