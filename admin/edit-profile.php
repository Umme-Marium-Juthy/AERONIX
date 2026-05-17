<?php 
session_start();
include('../includes/admin-header.php'); 
$admin_name = $_SESSION['admin_name'];
$admin_email = "admin@aeronix.com"; 
?>

<div class="profile-card">
    <div class="card-header">
        <h3 style="margin:0;">Account Settings</h3>
        <p style="color:#64748b; font-size:14px; margin:5px 0 0 0;">Update your profile information and password.</p>
    </div>

    <?php if(isset($_GET['success'])): ?>
    <div style="padding: 15px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0;">
        <i class="fas fa-check-circle"></i> Profile updated successfully!
    </div>
    <?php endif; ?>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'wrongpassword'): ?>
        <div style="padding: 15px; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca;">
          <i class="fas fa-exclamation-circle"></i> Current password does not match!
        </div>
    <?php endif; ?>

    <form action="../actions/update_profile.php" method="POST" enctype="multipart/form-data">
        <div class="profile-section">
            <div class="avatar-upload">
                <div class="avatar-preview">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $admin_name; ?>&size=150" id="imagePreview">
                </div>
                <div class="avatar-edit">
                    <input type='file' name="profile_image" id="imageUpload" accept=".png, .jpg, .jpeg" />
                    <label for="imageUpload"><i class="fas fa-camera"></i> Change Photo</label>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="admin_name" value="<?php echo $admin_name; ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="admin_email" value="<?php echo $admin_email; ?>" required>
                </div>
            </div>

            <hr style="margin: 30px 0; border: 0; border-top: 1px solid #e2e8f0;">

            <h4 style="margin-bottom: 20px; color: #1e293b;"><i class="fas fa-lock" style="margin-right:10px;"></i>Change Password</h4>
            <div class="form-grid">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Min. 8 characters">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="save-btn">Save Changes</button>
                <button type="button" class="cancel-btn" onclick="window.history.back();">Cancel</button>
            </div>
        </div>
    </form>
</div>

<style>
.profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    max-width: 800px;
    margin: 20px auto;
    overflow: hidden;
}

.card-header {
    padding: 30px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.profile-section { padding: 30px; }

/* Avatar Styling */
.avatar-upload {
    position: relative;
    max-width: 150px;
    margin: 0 auto 40px auto;
    text-align: center;
}

.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #f1f5f9;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.avatar-preview img { width: 100%; height: 100%; object-fit: cover; }

.avatar-edit { margin-top: 10px; }
.avatar-edit input { display: none; }
.avatar-edit label {
    font-size: 13px;
    color: var(--accent-color);
    cursor: pointer;
    font-weight: 600;
}

/* Form Styling */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }

.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; font-size: 14px; }
.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-sizing: border-box;
    transition: 0.3s;
}
.form-group input:focus { border-color: var(--accent-color); outline: none; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1); }

.form-actions { margin-top: 30px; display: flex; gap: 15px; }

.save-btn { background: var(--primary-bg); color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; }
.cancel-btn { background: #f1f5f9; color: #475569; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; }

.save-btn:hover { opacity: 0.9; }
</style>

<script>
// Live Image Preview
document.getElementById('imageUpload').onchange = function (evt) {
    const [file] = this.files;
    if (file) {
        document.getElementById('imagePreview').src = URL.createObjectURL(file);
    }
}
</script>

<?php include('../includes/admin-footer.php'); ?>