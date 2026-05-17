<?php
include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT image FROM blogs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $post = $stmt->fetch();

    if ($post) {
        
        $image_path = "../assets/images/blogs/" . $post['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }

        // Delete the post from the database
        $del_stmt = $conn->prepare("DELETE FROM blogs WHERE id = :id");
        $del_stmt->execute([':id' => $id]);

        echo "<script>alert('Post Deleted Successfully!'); window.location.href='manage-posts.php';</script>";
    }
}
?>