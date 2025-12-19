<?php
session_start();

header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    
    if (!empty($message) && strlen($message) > 500) {
        $errors[] = "Message cannot exceed 500 characters.";
    }
    
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['submitted_at'] = date('Y-m-d H:i:s');
        
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Form Submitted Successfully</title>
            <link rel="stylesheet" href="style.css">
            <style>
                .success-container {
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: rgba(255, 255, 255, 0.1);
                    border-radius: 10px;
                    color: white;
                }
                .success-message {
                    color: #00ff66;
                    font-size: 24px;
                    margin-bottom: 20px;
                }
                .data-item {
                    margin: 10px 0;
                    padding: 10px;
                    background-color: rgba(0, 0, 0, 0.3);
                    border-radius: 5px;
                }
                .back-link {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    background-color: #00ff66;
                    color: #000;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                }
                .back-link:hover {
                    background-color: #00cc52;
                }
            </style>
        </head>
        <body>
            <div class="success-container">
                <h1 class="success-message">✓ Form Submitted Successfully!</h1>
                
                <div class="data-item">
                    <strong>Username:</strong> <?php echo htmlspecialchars($username); ?>
                </div>
                
                <div class="data-item">
                    <strong>Email:</strong> <?php echo htmlspecialchars($email); ?>
                </div>
                
                <div class="data-item">
                    <strong>Password Hash:</strong> <?php echo substr($hashedPassword, 0, 30) . '...'; ?>
                </div>
                
                <?php if (!empty($message)): ?>
                <div class="data-item">
                    <strong>Message:</strong> <?php echo nl2br(htmlspecialchars($message)); ?>
                </div>
                <?php endif; ?>
                
                <div class="data-item">
                    <strong>Submitted At:</strong> <?php echo $_SESSION['submitted_at']; ?>
                </div>
                
                <div class="data-item">
                    <strong>Server Info:</strong> PHP <?php echo phpversion(); ?> on <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?>
                </div>
                
                <a href="website.html" class="back-link">← Back to Website</a>
            </div>
        </body>
        </html>
        <?php
        
    } else {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Form Validation Errors</title>
            <link rel="stylesheet" href="style.css">
            <style>
                .error-container {
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: rgba(255, 0, 0, 0.1);
                    border-radius: 10px;
                    color: white;
                }
                .error-message {
                    color: #ff4444;
                    font-size: 24px;
                    margin-bottom: 20px;
                }
                .error-list {
                    list-style: none;
                    padding: 0;
                }
                .error-list li {
                    margin: 10px 0;
                    padding: 10px;
                    background-color: rgba(255, 0, 0, 0.2);
                    border-left: 4px solid #ff4444;
                    border-radius: 5px;
                }
                .back-link {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 10px 20px;
                    background-color: #ff4444;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                }
                .back-link:hover {
                    background-color: #cc0000;
                }
            </style>
        </head>
        <body>
            <div class="error-container">
                <h1 class="error-message">⚠ Validation Errors</h1>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="website.html" class="back-link">← Go Back and Fix Errors</a>
            </div>
        </body>
        </html>
        <?php
    }
    
} else {
    header('Location: website.html');
    exit();
}
?>

