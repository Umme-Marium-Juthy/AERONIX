<?php 
include '../includes/db.php'; 

// 1. Authentication Check
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-posts.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = :id");
$stmt->execute([':id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    echo "<script>alert('Post not found!'); window.location.href='manage-posts.php';</script>";
    exit;
}

include '../includes/header.php';
?>
<style>
    .admin-form-section{
        overflow: hidden;
        padding-top: 100px !important;
        margin-top: 0 !important;
    }
</style>

<main class="admin-form-section" style="margin-top: 100px; background: #f4f7f6; padding: 50px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="post-card shadow-lg bg-white p-5 rounded-4">
                    <h2 class="fw-bold text-center mb-4" style="color: #38bdf8;">Edit Blog Post</h2>
                    
                    <form action="update-post.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $blog['id']; ?>">

                        <div class="mb-4">
                            <label class="form-label fw-bold">Post Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="Technology" <?php echo ($blog['category_name'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                                    <option value="Software Development" <?php echo ($blog['category_name'] == 'Software Development') ? 'selected' : ''; ?>>Software Development</option>
                                    <option value="Cyber Security" <?php echo ($blog['category_name'] == 'Cyber Security') ? 'selected' : ''; ?>>Cyber Security</option>
                                    <option value="AI & Data" <?php echo ($blog['category_name'] == 'AI & Data') ? 'selected' : ''; ?>>AI & Data</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Change Image (Optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted d-block mt-1">Current: <b><?php echo $blog['image']; ?></b></small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">YouTube Video ID</label>
                            <input type="text" name="video_url" class="form-control" value="<?php echo htmlspecialchars($blog['video_url']); ?>" placeholder="e.g. dQw4w9WgXcQ">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Content</label>
                            <textarea name="content" class="form-control" rows="10" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="update" class="btn btn-primary btn-lg border-0" style="background: #38bdf8;">Update Post</button>
                            <a href="manage-posts.php" class="btn btn-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>