<?php
/**
 * PageTurner Bookstore - Login Page
 * Description: User authentication page
 */
$pageTitle = 'Login';
$pageDescription = 'Login to your PageTurner Bookstore account to manage orders, wishlist, and profile.';
$currentPage = 'login';

// Start session before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

// Handle login form submission - MUST be before header include to allow redirect
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        require_once 'config/database.php';
        require_once 'includes/functions.php';
        $pdo = getDBConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = TRUE");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = (bool)$user['is_admin'];
                
                // Update last login
                $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
                $stmt->execute([$user['user_id']]);
                
                // Redirect to homepage
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username/email or password.';
            }
        } else {
            $error = 'Database connection error. Please try again later.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container">
    <div class="auth-container fade-in">
        <h2>Login to Your Account</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login.php" class="needs-validation">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" class="form-control" 
                       placeholder="Enter your username or email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" 
                       placeholder="Enter your password" required minlength="6">
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Login</button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p style="margin-top: 10px;"><small>Demo: admin / password</small></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>