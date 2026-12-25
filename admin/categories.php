<?php
require_once '../includes/db.php';

$page_title = 'Manage Categories';
$current_page = 'admin';
$base_path = '../';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: categories.php?msg=deleted');
    exit;
}

$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) AS posts_count 
    FROM categories c 
    LEFT JOIN posts p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.name
")->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 px-0">
            <div class="admin-sidebar">
                <div class="px-3 mb-4">
                    <h6 style="color: var(--gold); font-weight:700;">Admin Panel</h6>
                    <small class="text-white-50">Discover Egypt</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link active" href="categories.php"><i class="bi bi-tags"></i> Categories</a>
                    <a class="nav-link" href="posts.php"><i class="bi bi-file-earmark-text"></i> Posts</a>
                    <a class="nav-link" href="add_post.php"><i class="bi bi-plus-circle"></i> Add Post</a>
                    <a class="nav-link" href="add_category.php"><i class="bi bi-folder-plus"></i> Add Category</a>
                    <hr class="mx-3" style="border-color: rgba(255,255,255,0.15);">
                    <a class="nav-link" href="../index.php"><i class="bi bi-house"></i> View Website</a>
                </nav>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 py-4 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color: var(--navy); font-weight:700;">Manage Categories</h2>
                <a href="add_category.php" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Add Category</a>
            </div>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
                <div class="alert alert-success">Category deleted successfully.</div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
                <div class="alert alert-success">Category added successfully.</div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body">
                    <?php if (empty($categories)): ?>
                        <p class="text-muted text-center py-4">No categories yet. <a href="add_category.php">Add the first category</a></p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Posts</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $cat): ?>
                                        <tr>
                                            <td><?php echo $cat['id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars(mb_substr($cat['description'] ?? '', 0, 60)); ?></td>
                                            <td><span class="badge bg-dark"><?php echo $cat['posts_count']; ?></span></td>
                                            <td>
                                                <a href="categories.php?delete=<?php echo $cat['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this category?');">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
