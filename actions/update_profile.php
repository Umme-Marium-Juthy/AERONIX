<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_SESSION['admin_id'];
    $new_name = $_POST['admin_name'];
    $new_email = $_POST['admin_email'];

    try {
        // 1. Name and Email Update
        $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name'  => $new_name,
            ':email' => $new_email,
            ':id'    => $admin_id
        ]);

        $_SESSION['admin_name'] = $new_name;

        // 2. Profile Image Update
        if (!empty($_FILES['profile_image']['name'])) {
            $target_dir = "../uploads/profile/";
            
            // Folder existence check and creation
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $file_name = time() . "_" . basename($_FILES['profile_image']['name']);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                $img_sql = "UPDATE users SET profile_pic = :pic WHERE id = :id";
                $conn->prepare($img_sql)->execute([':pic' => $file_name, ':id' => $admin_id]);
            }
        }

        // 3. Password Update
        if (!empty($_POST['new_password'])) {
            $current_pass = $_POST['current_password'];
            $new_pass_hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

            // Current password check
            $check_sql = "SELECT password FROM users WHERE id = :id";
            $stmt = $conn->prepare($check_sql);
            $stmt->execute([':id' => $admin_id]);
            $user = $stmt->fetch();

            if ($user && password_verify($current_pass, $user['password'])) {
                $up_pass_sql = "UPDATE users SET password = :pass WHERE id = :id";
                $conn->prepare($up_pass_sql)->execute([':pass' => $new_pass_hash, ':id' => $admin_id]);
            } else {
                header("Location: ../admin/edit-profile.php?error=wrongpassword");
                exit();
            }
        }

        header("Location: ../admin/edit-profile.php?success=updated");
        exit();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}