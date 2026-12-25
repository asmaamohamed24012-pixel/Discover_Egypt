<?php
require_once '../includes/db.php';

$page_title = 'Add Category';
$current_page = 'admin';
$base_path = '../';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $error = 'Category name is required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        header('Location: categories.php?msg=added');
        exit;
    }
}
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
                    <a class="nav-link" href="categories.php"><i class="bi bi-tags"></i> Categories</a>
                    <a class="nav-link" href="posts.php"><i class="bi bi-file-earmark-text"></i> Posts</a>
                    <a class="nav-link" href="add_post.php"><i class="bi bi-plus-circle"></i> Add Post</a>
                    <a class="nav-link active" href="add_category.php"><i class="bi bi-folder-plus"></i> Add Category</a>
                    <hr class="mx-3" style="border-color: rgba(255,255,255,0.15);">
                    <a class="nav-link" href="../index.php"><i class="bi bi-house"></i> View Website</a>
                </nav>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 py-4 px-4">
            <h2 class="mb-4" style="color: var(--navy); font-weight:700;">Add New Category</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border-radius: 16px; max-width: 600px;">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                   placeholder="e.g. Historical Sites & Monuments">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Short description of the category"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold">Save Category</button>
                        <a href="categories.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
