<?php 
include '../includes/db.php'; 
include '../includes/header.php';
?>

<style>
    .admin-form-section {
        background: #f8f9fa;
        padding: 60px 0;
        min-height: 80vh;
    }
    .row{
        margin-top: 75px;
    }
    .post-card {
        background: #ffffff;
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        padding: 40px;
    }

    .post-card h2{
        color: #38bdf8;
    }
    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control:focus, 
    .form-select:focus {
      border-color: #dee2e6 !important;
      outline: none !important; 
      box-shadow: none !important; 
    }
    .form-control:focus {
      border-color: #38bdf8 !important;
    }
    .badge {
      color: white;
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: 1.5px;
      font-size: 14px;
      display: inline-block;
      margin-bottom: 15px;
    }
    .btn-publish {
        background: #38bdf8;
        border: none;
        padding: 12px;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-publish:hover {
        background: #0ea5e9;
        transform: translateY(-2px);
    }
</style>

<main class="admin-form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="post-card">
                    <!-- Post Form -->
                    <div class="text-center mb-5">
                        <h2 class="fw-bold">Create New Post</h2>
                        <p class="text-muted">Publish your latest software insights and news to AERONIX portal.</p>
                    </div>

                    <form action="save-post.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label">Post Title</label>
                            <input type="text" name="title" class="form-control form-control-lg" placeholder="Enter a catchy title..." required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="Technology">Technology</option>
                                    <option value="Software Development">Software Development</option>
                                    <option value="Cyber Security">Cyber Security</option>
                                    <option value="AI & Data">AI & Data</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Featured Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">YouTube Video ID (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">v=</span>
                                <input type="text" name="video_url" class="form-control" placeholder="Example: dQw4w9WgXcQ">
                            </div>
                            <small class="text-muted mt-2 d-block">Enter the 11-character video ID from the YouTube URL.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Blog Content</label>
                            <textarea name="content" class="form-control" rows="12" placeholder="Start writing your insights..." required></textarea>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" name="submit" class="btn btn-primary btn-publish text-white">
                                <i class="fas fa-paper-plane me-2"></i> Publish Insight
                            </button>
                        </div>
                    </form>

                    <div class="mt-5 p-4 border rounded bg-light shadow-sm" id="preview-section" style="display:none">
                        <h4 class="text-primary border-bottom pb-2 mb-3">Post Preview</h4>
                        <div class="preview-content">
                            <h1 id="preview-title" class="fw-bold text-dark"></h1>
                            <div class="mb-3 text-muted">
                                <span class="badge bg-primary" id="preview-category">Category</span> | 
                                <small>Posted on: <?php echo date('M d, Y'); ?></small>
                            </div>
                            <div id="preview-body" class="text-secondary" style="line-height: 1.8; white-space: pre-wrap;">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.querySelector('input[name="title"]');
    const categoryInput = document.querySelector('select[name="category"]');
    const contentInput = document.querySelector('textarea[name="content"]');
    
    const previewSection = document.getElementById('preview-section');
    const previewTitle = document.getElementById('preview-title');
    const previewCategory = document.getElementById('preview-category');
    const previewBody = document.getElementById('preview-body');

    function updatePreview() {
        // If any of the fields have content, show the preview section and update its content
        if(titleInput.value || contentInput.value) {
            previewSection.style.display = 'block';
            previewTitle.innerText = titleInput.value || "Your Title Here";
            previewCategory.innerText = categoryInput.value || "Category";
            previewBody.innerText = contentInput.value || "Your content will appear here...";
        } else {
            previewSection.style.display = 'none';
        }
    }

    // Add event listeners for input events
    titleInput.addEventListener('input', updatePreview);
    categoryInput.addEventListener('change', updatePreview);
    contentInput.addEventListener('input', updatePreview);
});
</script>

<?php 
include '../includes/footer.php'; 
?>