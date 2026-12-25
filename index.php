<?php
require_once 'includes/db.php';

$page_title = 'Home';
$current_page = 'home';
$base_path = '';

// Fetch all posts with category name
$stmt = $pdo->query("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll();

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Discover the Treasures of Egypt</h1>
        <p class="lead">From the timeless Pyramids of Giza to the crystal-clear waters of the Red Sea — a luxury journey through Egypt’s most beautiful destinations</p>
        <a href="#destinations" class="btn btn-gold">Explore Destinations</a>
    </div>
</section>

<!-- Destinations -->
<section class="py-5" id="destinations">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Latest Destinations</h2>
            <p class="section-subtitle">A curated selection of Egypt’s finest tourist attractions</p>
        </div>

        <?php if (empty($posts)): ?>
            <div class="alert alert-info text-center">No posts yet. Add content from the Admin panel.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="destination-card">
                            <?php if (!empty($post['image'])): ?>
                                <img src="<?php echo htmlspecialchars($post['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height:220px;">
                                    <span class="text-white fs-1">🏛️</span>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <?php if ($post['category_name']): ?>
                                    <span class="category-badge"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                <?php endif; ?>
                                <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 120)) . '...'; ?></p>
                                <a href="post.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-gold mt-2">Read More</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Categories highlight -->
<section class="py-5" style="background: linear-gradient(180deg, #EDE6D9 0%, #F8F5F0 100%);">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Categories</h2>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-4">
                    <div class="stat-card text-center h-100">
                        <h5 class="mb-2" style="color: var(--navy); font-weight:700;"><?php echo htmlspecialchars($cat['name']); ?></h5>
                        <p class="small mb-0"><?php echo htmlspecialchars($cat['description'] ?? ''); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
