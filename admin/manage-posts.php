<?php 
include '../includes/db.php'; 
include '../includes/header.php';
?>

<style>
    .admin-form-section{
        overflow: hidden;
        background: #fff !important;
        padding: 100px 0px !important; 
        margin-top: 0 !important;
    }
    .admin-form-section h2{
        color: #0ea5e9;
    }

</style>

<main class="admin-form-section" style="margin-top: 100px; min-height: 80vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Manage All Posts</h2>
            <a href="add-post.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Post</a>
        </div>

        <div class="card shadow-lg border-0" style="background: #ffffff; border-radius: 15px; overflow: hidden; box-shadow: 0 15px 35px rgba(56, 189, 248, 0.12) !important;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Media</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->query("SELECT * FROM blogs ORDER BY id DESC");
                            while($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <?php if (!empty($row['image'])): ?>
                                         <img src="../assets/images/blogs/<?php echo $row['image']; ?>" 
                                         class="rounded-3 shadow-sm" 
                                        style="width: 70px; height: 45px; object-fit: cover; border: 1px solid #eee;">
                                    <?php elseif (!empty($row['video_url'])): ?>
                                        <div class="position-relative" style="width: 70px; height: 45px;">
                                            <img src="https://img.youtube.com/vi/<?php echo $row['video_url']; ?>/mqdefault.jpg" 
                                            class="rounded-3 shadow-sm" 
                                            style="width: 100%; height: 100%; object-fit: cover; border: 1px solid #eee;">
                                            <i class="fas fa-play-circle position-absolute top-50 start-50 translate-middle text-white shadow-lg" 
                                            style="font-size: 1.2rem; opacity: 0.9;"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center border" 
                                        style="width: 70px; height: 45px; color: #ccc;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?php echo mb_strimwidth($row['title'], 0, 40, "..."); ?></td>
                                <td><span class="badge bg-soft-primary text-primary border border-primary"><?php echo $row['category_name']; ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td class="text-center">
                                    <a href="edit-post.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info me-2">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete-post.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Are you sure you want to delete this post?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>