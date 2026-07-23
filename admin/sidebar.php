        <h3>Admin Panel</h3>
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>"><span class="material-icons">dashboard</span> Dashboard</a>
        <a href="books.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'books.php' ? 'active' : ''; ?>"><span class="material-icons">menu_book</span> Manage Books</a>
        <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : ''; ?>"><span class="material-icons">inventory_2</span> Orders</a>
        <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>"><span class="material-icons">people</span> Users</a>
        <a href="messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : ''; ?>"><span class="material-icons">mail_outline</span> Messages</a>
        <a href="templates.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'templates.php' ? 'active' : ''; ?>"><span class="material-icons">palette</span> Templates</a>
        <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : ''; ?>"><span class="material-icons">settings</span> Settings</a>
        <a href="../index.php"><span class="material-icons">arrow_back</span> Back to Site</a>
