<?php
/**
 * PageTurner Bookstore - Contact Page
 * Description: Contact form with interactive map
 */
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with PageTurner Bookstore. Send us a message, find our location, or reach out via phone or email.';
$pageKeywords = 'contact, bookstore, support, Windsor, Ontario';
$currentPage = 'contact';

require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        $pdo = getDBConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = 'Thank you for your message! We will get back to you within 24-48 hours.';
        }
    }
}
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <span>Contact Us</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Get in Touch</h2>
            <p>We'd love to hear from you! Send us a message or visit our store.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1000px; margin: 0 auto;">
            <!-- Contact Form -->
            <div class="fade-in">
                <div class="card" style="padding: 30px;">
                    <h3>Send Us a Message</h3>
                    
                    <?php if ($success): ?>
                        <div class="form-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="contact.php" class="needs-validation">
                        <div class="form-group">
                            <label for="name">Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required placeholder="Your full name">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" required placeholder="your@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="What's this about?">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" class="form-control" required placeholder="Your message..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Info & Map -->
            <div class="fade-in">
                <div class="card" style="padding: 30px; margin-bottom: 20px;">
                    <h3>Contact Information</h3>
                    <p><span class="material-icons" style="vertical-align: middle;">location_on</span> <strong>Address:</strong> 401 Sunset Ave, Windsor, ON N9B 3P4</p>
                    <p><span class="material-icons" style="vertical-align: middle;">phone</span> <strong>Phone:</strong> (519) 555-BOOK</p>
                    <p><span class="material-icons" style="vertical-align: middle;">email</span> <strong>Email:</strong> info@pageturner.com</p>
                    <p><span class="material-icons" style="vertical-align: middle;">schedule</span> <strong>Hours:</strong> Mon-Fri: 9AM-6PM, Sat: 10AM-4PM, Sun: Closed</p>
                </div>
                
                <div class="map-container" style="height: 300px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d188.155374540312!2d-83.0332!3d42.3149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x883b2b0b0b0b0b0b%3A0x0!2s401+Sunset+Ave%2C+Windsor%2C+ON+N9B+3P4!5e0!3m2!1sen!2sca!4v1"
                        allowfullscreen="" 
                        loading="lazy"
                        title="PageTurner Bookstore Location">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>