<?php
session_start();

/**
 * Simple PHP + JSON user registration example.
 * - Validates inputs (required, email, password rules, confirm password)
 * - Prevents duplicate emails
 * - Hashes password with password_hash()
 * - Stores users in users.json with file locking
 * - Basic CSRF protection via session token
 */

// Path to JSON file
define('USERS_FILE', __DIR__ . '/users.json');

// Ensure users.json exists and is a valid JSON array
if (!file_exists(USERS_FILE)) {
    file_put_contents(USERS_FILE, json_encode([], JSON_PRETTY_PRINT));
}

// Helper: sanitize output for HTML
function e($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Create CSRF token if missing
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$errors = [];
$old = ['name'=>'', 'email'=>''];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = "Invalid form submission (CSRF token mismatch).";
    } else {
        // Collect & sanitize input (trim)
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $old['name'] = $name;
        $old['email'] = $email;

        // Validation: required
        if ($name === '') {
            $errors['name'] = "Name is required.";
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = "Name must be 100 characters or fewer.";
        }

        if ($email === '') {
            $errors['email'] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        }

        if ($password === '') {
            $errors['password'] = "Password is required.";
        } else {
            // Password rules: min 8 chars, at least one number, one upper-case and one special char
            $pwErrors = [];
            if (mb_strlen($password) < 8) {
                $pwErrors[] = "at least 8 characters";
            }
            if (!preg_match('/[A-Z]/', $password)) {
                $pwErrors[] = "one uppercase letter";
            }
            if (!preg_match('/[0-9]/', $password)) {
                $pwErrors[] = "one number";
            }
            if (!preg_match('/[\W_]/', $password)) {
                $pwErrors[] = "one special character";
            }
            if (!empty($pwErrors)) {
                $errors['password'] = "Password must contain: " . implode(', ', $pwErrors) . ".";
            }
        }

        if ($confirm !== $password) {
            $errors['confirm_password'] = "Passwords do not match.";
        }

        // If no validation errors so far, proceed to check JSON and store user
        if (empty($errors)) {
            // Read users.json safely
            $raw = @file_get_contents(USERS_FILE);
            if ($raw === false) {
                $errors[] = "Unable to read users storage file.";
            } else {
                $users = json_decode($raw, true);
                if (!is_array($users)) {
                    $users = [];
                }

                // Check for duplicate email (case-insensitive)
                $emailLower = mb_strtolower($email, 'UTF-8');
                $duplicate = false;
                foreach ($users as $u) {
                    if (isset($u['email']) && mb_strtolower($u['email'], 'UTF-8') === $emailLower) {
                        $duplicate = true;
                        break;
                    }
                }

                if ($duplicate) {
                    $errors['email'] = "This email is already registered.";
                } else {
                    // Prepare user record
                    $userRecord = [
                        'id' => uniqid('', true),
                        'name' => $name,
                        'email' => $email,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                        'registered_at' => (new DateTime('now', new DateTimeZone('UTC')))->format(DateTime::ATOM)
                    ];

                    // Append and write back with exclusive locking
                    $users[] = $userRecord;
                    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

                    // Write safely
                    $fp = @fopen(USERS_FILE, 'c+');
                    if ($fp === false) {
                        $errors[] = "Unable to open users file for writing.";
                    } else {
                        // Acquire exclusive lock
                        if (flock($fp, LOCK_EX)) {
                            // truncate and write
                            ftruncate($fp, 0);
                            rewind($fp);
                            $bytes = fwrite($fp, $json);
                            fflush($fp);
                            flock($fp, LOCK_UN);
                            fclose($fp);

                            if ($bytes === false) {
                                $errors[] = "Failed to write to users file.";
                            } else {
                                $success = true;
                                // Reset old values
                                $old = ['name'=>'', 'email'=>''];
                                // Regenerate CSRF token (optional)
                                $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
                            }
                        } else {
                            fclose($fp);
                            $errors[] = "Could not acquire lock on users file. Try again.";
                        }
                    }
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>User Registration</title>
<style>
    body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:#f4f6f8; padding:30px;}
    .container { max-width: 520px; margin: 0 auto; background: #fff; padding:20px; border-radius:10px; box-shadow: 0 8px 30px rgba(0,0,0,0.06);}
    h1 { margin-top:0; font-size: 20px; }
    label { display:block; margin-top:12px; font-weight:600; }
    input[type="text"], input[type="email"], input[type="password"] { width:100%; padding:10px; margin-top:6px; box-sizing:border-box; border:1px solid #d0d7de; border-radius:6px;}
    .error { color: #b00020; font-size: 13px; margin-top:6px; }
    .success { background:#e6ffed; color:#005a2b; border:1px solid #c3f0d1; padding:10px; border-radius:6px; }
    .btn { margin-top:16px; padding:10px 16px; border:0; border-radius:8px; background:#2563eb; color:#fff; cursor:pointer; }
    .small { font-size:13px; color:#586069; margin-top:8px; }
</style>
</head>
<body>
<div class="container">
    <h1>Create an Account</h1>

    <?php if ($success): ?>
        <div class="success">Registration successful. You may now log in (not implemented in this example).</div>
    <?php endif; ?>

    <?php if (!empty($errors) && !$success): ?>
        <div style="background:#fff0f0;border:1px solid #ffdede;padding:10px;border-radius:6px;margin-bottom:12px;">
            <strong>There were problems with your submission:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
                <?php foreach ($errors as $k => $err): ?>
                    <?php if (is_string($k)): ?>
                        <li><?php echo e($err); ?></li>
                    <?php else: ?>
                        <li><?php echo e($err); ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="<?php echo e($old['name']); ?>" required maxlength="100" />
        <?php if (!empty($errors['name'])): ?><div class="error"><?php echo e($errors['name']); ?></div><?php endif; ?>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?php echo e($old['email']); ?>" required />
        <?php if (!empty($errors['email'])): ?><div class="error"><?php echo e($errors['email']); ?></div><?php endif; ?>

        <label for="password">Password <span class="small">(min 8 chars, 1 uppercase, 1 number, 1 special)</span></label>
        <input id="password" name="password" type="password" required />
        <?php if (!empty($errors['password'])): ?><div class="error"><?php echo e($errors['password']); ?></div><?php endif; ?>

        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" required />
        <?php if (!empty($errors['confirm_password'])): ?><div class="error"><?php echo e($errors['confirm_password']); ?></div><?php endif; ?>

        <button type="submit" class="btn">Register</button>
    </form>

    <div class="small">
        This example stores user data in a local JSON file. For production use, prefer a proper database and extra security (email verification, HTTPS, rate-limiting).
    </div>
</div>
</body>
</html>
