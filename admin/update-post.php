<?php
include '../includes/db.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $video_url = $_POST['video_url'];
    $content = $_POST['content'];

    // If a new image is uploaded, process it; otherwise, keep the existing image
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/blogs/" . $image_name);
        
        $sql = "UPDATE blogs SET title=:title, content=:content, image=:image, video_url=:video_url, category_name=:category WHERE id=:id";
        $params = [':title'=>$title, ':content'=>$content, ':image'=>$image_name, ':video_url'=>$video_url, ':category'=>$category, ':id'=>$id];
    } else {
        // If no new image is uploaded, keep the existing image
        $sql = "UPDATE blogs SET title=:title, content=:content, video_url=:video_url, category_name=:category WHERE id=:id";
        $params = [':title'=>$title, ':content'=>$content, ':video_url'=>$video_url, ':category'=>$category, ':id'=>$id];
    }

    $stmt = $conn->prepare($sql);
    if ($stmt->execute($params)) {
        echo "<script>alert('Post Updated Successfully!'); window.location.href='manage-posts.php';</script>";
    }
}
?>