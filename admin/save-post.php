<?php
include '../includes/db.php';

if (isset($_POST['submit'])) {
    // 1. Input data fetching and cleaning
    $title    = htmlspecialchars($_POST['title']);
    $category = htmlspecialchars($_POST['category']);
    $video_url = trim($_POST['video_url']); 
    $content  = $_POST['content'];

    // 2. Image handling
    $image_name = time() . "_" . $_FILES['image']['name'];
    $image_tmp  = $_FILES['image']['tmp_name'];
    $upload_dir = "../assets/images/blogs/";
    $target_file = $upload_dir . $image_name;

    // 3. Validation check
    if (move_uploaded_file($image_tmp, $target_file)) {
        try {
            // 4. Database query (using PDO)
            $sql = "INSERT INTO blogs (title, content, image, video_url, category_name, created_at) 
                    VALUES (:title, :content, :image, :video_url, :category, NOW())";
            
            $stmt = $conn->prepare($sql);
            
            $stmt->execute([
                ':title'     => $title,
                ':content'   => $content,
                ':image'     => $image_name,
                ':video_url' => $video_url,
                ':category'  => $category
            ]);

            // 5. Success feedback and redirection
            echo "<script>
                    alert('Post Published Successfully to AERONIX!');
                    window.location.href='../blog.php';
                  </script>";

        } catch (PDOException $e) {
            // Error handling
            die("Database Error: " . $e->getMessage());
        }
    } else {
        echo "<script>alert('Error: Failed to upload image. Please check folder permissions.'); history.back();</script>";
    }
} else {
    header("Location: add-post.php");
    exit();
}
?>