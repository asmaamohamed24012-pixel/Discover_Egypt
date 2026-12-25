<?php
require_once 'includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit;
}

$page_title = $post['title'];
$current_page = 'post';
$base_path = '';

// Related posts (same category)
$related = $pdo->prepare("
    SELECT id, title, image FROM posts 
    WHERE category_id = ? AND id != ? 
    ORDER BY created_at DESC LIMIT 3
");
$related->execute([$post['category_id'], $id]);
$related_posts = $related->fetchAll();
?>
<?php include 'includes/header.php'; ?>

<!-- Post Hero -->
<div class="post-hero" style="background-image: url('<?php echo !empty($post['image']) ? htmlspecialchars($post['image']) : 'https://images.unsplash.com/photo-1503177119275-0aa32b3a9368?w=1200'; ?>');">
</div>

<section class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article class="post-content">
                <?php if ($post['category_name']): ?>
                    <span class="category-badge mb-3"><?php echo htmlspecialchars($post['category_name']); ?></span>
                <?php endif; ?>
                
                <h1 class="mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
                
                <div class="post-meta mb-4">
                    <i class="bi bi-calendar3"></i>
                    <?php echo date('d M Y', strtotime($post['created_at'])); ?>
                </div>
                
                <div class="post-body" style="font-size: 1.1rem; line-height: 1.9;">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>
                
                <hr class="my-4">
                
                <a href="index.php" class="btn btn-outline-gold">
                    <i class="bi bi-arrow-left"></i> Back to Home
                </a>
            </article>
        </div>
        
        <?php if (!empty($related_posts)): ?>
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="post-content" style="margin-top: -80px;">
                <h5 class="mb-3" style="color: var(--navy); font-weight:700;">Related Destinations</h5>
                <?php foreach ($related_posts as $rel): ?>
                    <a href="post.php?id=<?php echo $rel['id']; ?>" class="d-flex align-items-center mb-3 text-decoration-none">
                        <?php if ($rel['image']): ?>
                            <img src="<?php echo htmlspecialchars($rel['image']); ?>" alt="" style="width:70px; height:50px; object-fit:cover; border-radius:8px;" class="me-3">
                        <?php endif; ?>
                        <span style="color: var(--navy); font-weight:600; font-size:0.95rem;"><?php echo htmlspecialchars($rel['title']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
