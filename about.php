<?php
/**
 * PageTurner Bookstore - About Us Page
 * Description: Information about the bookstore, its mission, and team
 */
$pageTitle = 'About Us';
$pageDescription = 'Learn about PageTurner Bookstore - our mission, values, and the team behind your favorite online bookstore.';
$pageKeywords = 'about, bookstore, mission, team, Windsor, Ontario';
$currentPage = 'about';

require_once 'includes/header.php';
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Home</a>
        <span>›</span>
        <span>About Us</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>About PageTurner Bookstore</h2>
        </div>
        
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="card" style="padding: 40px;">
                <h3>Our Story</h3>
                <p>Founded in 2024 in Windsor, Ontario, PageTurner Bookstore was born from a simple idea: every great journey begins with a book. We believe that reading opens doors to new worlds, sparks imagination, and connects people across cultures and generations.</p>
                
                <p>Our mission is to make quality literature accessible to everyone. We curate a diverse collection spanning fiction, non-fiction, science fiction, mystery, romance, fantasy, biography, history, technology, and children's books. Each book in our catalog is carefully selected to ensure it meets our standards of quality and relevance.</p>
                
                <h3>What Sets Us Apart</h3>
                <ul style="list-style: disc; padding-left: 20px; margin: 20px 0;">
                    <li><strong>Curated Selection:</strong> Over 20,000 hand-picked titles across 10+ genres</li>
                    <li><strong>Multiple Formats:</strong> Paperback, Hardcover, Large Print, and Audio options</li>
                    <li><strong>Competitive Pricing:</strong> Regular discounts and a price-match guarantee</li>
                    <li><strong>Fast Shipping:</strong> Free shipping on orders over $50 across Canada</li>
                    <li><strong>Community Focused:</strong> Customer reviews, ratings, and personalized recommendations</li>
                </ul>
                
                <h3>Our Commitment</h3>
                <p>We are committed to promoting literacy and a love for reading in our community. A portion of every sale goes toward supporting local libraries and literacy programs in Windsor-Essex County.</p>
                
                <h3>Visit Us</h3>
                <p>While we primarily operate online, we welcome you to visit our headquarters in Windsor, Ontario. We're always happy to meet fellow book lovers!</p>
                
                <p style="margin-top: 20px;"><span class="material-icons" style="vertical-align: middle;">location_on</span> <strong>Location:</strong> University of Windsor, Windsor, ON, Canada</p>
                <p><span class="material-icons" style="vertical-align: middle;">phone</span> <strong>Phone:</strong> (519) 555-BOOK</p>
                <p><span class="material-icons" style="vertical-align: middle;">email</span> <strong>Email:</strong> info@pageturner.com</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section" style="background: var(--bg-tertiary);">
    <div class="container">
        <div class="section-title">
            <h2>Our Team</h2>
        </div>
        <div class="features-grid" style="max-width: 800px; margin: 0 auto;">
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">badge</span></div>
                <h3>Sarah Mitchell</h3>
                <p>Founder & CEO</p>
                <p style="font-size: 0.9rem;">Book lover and entrepreneur with 15 years in publishing.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">code</span></div>
                <h3>James Chen</h3>
                <p>Technical Lead</p>
                <p style="font-size: 0.9rem;">Full-stack developer passionate about creating seamless user experiences.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><span class="material-icons">menu_book</span></div>
                <h3>Emily Rodriguez</h3>
                <p>Head Curator</p>
                <p style="font-size: 0.9rem;">Literary expert with an eye for hidden gems and bestsellers.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>