<?php
$pageTitle = 'My Profile';
$currentPage = 'profile';
require_once 'includes/header.php';
requireAuth();

$user = getUserById($_SESSION['user_id']);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $postal = trim($_POST['postal'] ?? '');
    
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, address=?, city=?, province=?, postal_code=? WHERE user_id=?");
        $stmt->execute([$firstName, $lastName, $phone, $address, $city, $province, $postal, $_SESSION['user_id']]);
        $success = 'Profile updated successfully!';
        $user = getUserById($_SESSION['user_id']);
    }
}
?>

<div class="container">
    <div class="breadcrumbs"><a href="index.php">Home</a> <span>›</span> <span>My Profile</span></div>
</div>

<section class="section">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="section-title"><h2>My Profile</h2></div>
            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            
            <div class="card" style="padding: 30px;">
                <form method="POST" action="profile.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Province</label>
                            <input type="text" name="province" class="form-control" value="<?php echo htmlspecialchars($user['province'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" name="postal" class="form-control" value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
                </form>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="orders.php" class="btn btn-secondary">View My Orders</a>
                <a href="wishlist.php" class="btn btn-secondary" style="margin-left: 10px;">My Wishlist</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>