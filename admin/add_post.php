<?php
require_once '../includes/db.php';

$page_title = 'Add Post';
$current_page = 'admin';
$base_path = '../';

$error = '';

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $image = trim($_POST['image'] ?? '');

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $category_id, $image ?: null]);
        header('Location: posts.php?msg=added');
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
                    <a class="nav-link active" href="add_post.php"><i class="bi bi-plus-circle"></i> Add Post</a>
                    <a class="nav-link" href="add_category.php"><i class="bi bi-folder-plus"></i> Add Category</a>
                    <hr class="mx-3" style="border-color: rgba(255,255,255,0.15);">
                    <a class="nav-link" href="../index.php"><i class="bi bi-house"></i> View Website</a>
                </nav>
            </div>
        </div>

        <div class="col-md-9 col-lg-10 py-4 px-4">
            <h2 class="mb-4" style="color: var(--navy); font-weight:700;">Add New Post</h2>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (empty($categories)): ?>
                <div class="alert alert-warning">
                    You must add a category first before creating a post. 
                    <a href="add_category.php">Add a category now</a>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm" style="border-radius: 16px; max-width: 700px;">
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Post Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" required 
                                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                                       placeholder="e.g. The Pyramids of Giza">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">— Select Category —</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"
                                            <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Image URL (optional)</label>
                                <input type="url" name="image" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['image'] ?? ''); ?>"
                                       placeholder="https://example.com/image.jpg">
                                <div class="form-text">You can use links from Unsplash or any image hosting site</div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="8" required 
                                          placeholder="Write the destination description here..."><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-gold">Save Post</button>
                            <a href="posts.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
