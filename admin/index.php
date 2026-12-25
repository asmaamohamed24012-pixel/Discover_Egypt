<?php
require_once '../includes/db.php';

$page_title = 'Admin Dashboard';
$current_page = 'admin';
$base_path = '../';

// Stats
$posts_count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$cats_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Recent posts
$recent = $pdo->query("
    SELECT p.id, p.title, c.name AS category_name, p.created_at 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC LIMIT 5
")->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="admin-sidebar">
                <div class="px-3 mb-4">
                    <h6 class="text-gold mb-0" style="color: var(--gold); font-weight:700;">Admin Panel</h6>
                    <small class="text-white-50">Discover Egypt</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link" href="categories.php"><i class="bi bi-tags"></i> Categories</a>
                    <a class="nav-link" href="posts.php"><i class="bi bi-file-earmark-text"></i> Posts</a>
                    <a class="nav-link" href="add_post.php"><i class="bi bi-plus-circle"></i> Add Post</a>
                    <a class="nav-link" href="add_category.php"><i class="bi bi-folder-plus"></i> Add Category</a>
                    <hr class="mx-3" style="border-color: rgba(255,255,255,0.15);">
                    <a class="nav-link" href="../index.php"><i class="bi bi-house"></i> View Website</a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 py-4 px-4">
            <h2 class="mb-4" style="color: var(--navy); font-weight:700;">Welcome to the Admin Panel</h2>

            <!-- Stats -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3><?php echo $posts_count; ?></h3>
                        <p>Posts</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3><?php echo $cats_count; ?></h3>
                        <p>Categories</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <h3><?php echo $posts_count + $cats_count; ?></h3>
                        <p>Total Items</p>
                    </div>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="mb-0" style="color: var(--navy); font-weight:700;">Recent Posts</h5>
                </div>
                <div class="card-body px-4">
                    <?php if (empty($recent)): ?>
                        <p class="text-muted">No posts yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent as $p): ?>
                                        <tr>
                                            <td><?php echo $p['id']; ?></td>
                                            <td><?php echo htmlspecialchars($p['title']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($p['category_name'] ?? '—'); ?></span></td>
                                            <td><?php echo date('Y-m-d', strtotime($p['created_at'])); ?></td>
                                            <td>
                                                <a href="../post.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-gold" target="_blank">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <a href="posts.php" class="btn btn-gold mt-2">Manage All Posts</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
