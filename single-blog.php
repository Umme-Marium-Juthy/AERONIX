<?php
include 'includes/header.php';
include 'includes/db.php'; 

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/AERONIX/');
}
$search = ''; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    
    $stmt = $conn->prepare("SELECT * FROM blogs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$blog) {
        echo "<script>alert('Blog post not found!'); window.location.href='blog.php';</script>";
        exit();
    }
} else {
   
    header("Location: blog.php");
    exit();
}
?>

<style>
 /* ===================================
   AERONIX PREMIUM BLOG DETAILS DESIGN
   =================================== */
    body {
      background: #ffffff;
    }
    .aeronix-single-blog .blog-wrapper {
       background: #ffffff;
       padding: 60px 0;
    }
    .aeronix-single-blog {
      padding: 120px 0 90px;
    }

    /* Main Card */
    .aeronix-single-blog .blog-details-wrapper {
      background: #ffffff;
      padding: 50px;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.04);
    }

    /* Image */
    .aeronix-single-blog .blog-details-img img {
      width: 100%;
      border-radius: 14px;
      max-height: 520px;
      object-fit: cover;
      margin-bottom: 35px;
    }

    /* Meta */
    .aeronix-single-blog .blog-meta-data {
      font-size: 14px;
      color: #6b7280;
      margin-bottom: 15px;
    }

    .aeronix-single-blog .blog-meta-data .badge {
      background: #eef2ff;
      color: #f3f3f4;
      font-weight: 600;
      padding: 6px 14px;
      border-radius: 6px;
    }

    /* Title */
    .aeronix-single-blog .blog-title {
      font-size: 40px;
      font-weight: 700;
      color: #111827;
      line-height: 1.3;
      margin-bottom: 25px;
    }

    /* Content */
    .aeronix-single-blog .blog-main-content {
      font-size: 17px;
      line-height: 1.9;
      color: #374151;
    }

    .aeronix-single-blog .blog-main-content p {
      margin-bottom: 22px;
    }

    /* Share */
    .aeronix-single-blog .share-post-area {
      margin-top: 60px;
      padding: 25px 0;
      border-top: 1px solid #e5e7eb;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .aeronix-single-blog .share-links a {
      border-radius: 8px;
      font-size: 13px;
      padding: 8px 18px;
      transition: 0.3s;
    }

    .aeronix-single-blog .share-links a:hover {
      transform: translateY(-2px);
    }

    /* CTA Section */
    .aeronix-single-blog .cta-consultation-box {
      margin-top: 70px;
      padding: 70px 50px;
      border-radius: 22px;
      background: linear-gradient(135deg, #536488, #072650);
      text-align: center;
      color: white;
      box-shadow: 0 25px 70px rgba(0,0,0,0.1);
    }

    .aeronix-single-blog .cta-consultation-box h2 {
      font-size: 30px;
      margin-bottom: 15px;
    }

    .aeronix-single-blog .cta-consultation-box p {
      font-size: 16px;
      opacity: 0.85;
      color: white;
    }

    .aeronix-single-blog .cta-consultation-box .btn {
      margin-top: 20px;
      padding: 14px 40px;
      border-radius: 10px;
      font-weight: 600;
    }

    /* Sidebar */
    .aeronix-single-blog .sidebar-area {
      position: sticky;
      top: 100px;
    }
    .aeronix-single-blog .sidebar-widget {
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      margin-bottom: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .aeronix-single-blog .sidebar-widget h4 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 20px;
      color: #111827;
    }
  
    /* Sidebar Links */
    .aeronix-single-blog .sidebar-widget ul li {
      margin-bottom: 15px;
    }

    .aeronix-single-blog .sidebar-widget ul li a {
      color: #111827;
      font-weight: 500;
      transition: 0.3s;
    }

    .aeronix-single-blog .sidebar-widget ul li a:hover {
      color: #2563eb;
    }

    /* Search */
    .input-group .form-control:focus {
      outline: none !important; 
      box-shadow: none !important;  
      background-color: transparent;
    }

    .input-group:focus-within {
      box-shadow: none !important;
      outline: none !important;
    }

    .aeronix-single-blog .input-group input {
      border-radius: 8px 0 0 8px;
    }

    .aeronix-single-blog .input-group button {
      border-radius: 0 8px 8px 0;
    }
    .aeronix-single-blog .sidebar-widget .small{
      color: #fff;
    }

    .aeronix-btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 22px;
      background: #2563eb;
      color: #ffffff;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .aeronix-btn:hover {
      background: #1d4ed8;
      transform: translateY(-2px);
    }
   /* Responsive */
    @media (max-width: 991px) {
      .aeronix-single-blog .blog-details-wrapper {
        padding: 30px;
      }

      .aeronix-single-blog .blog-title {
        font-size: 28px;
      }
    }
</style>

<main class="aeronix-single-blog">
  <div class="container">
    <div class="row g-5">
      <!-- Left Content -->
      <div class="col-lg-8">
        <article class="blog-details-wrapper">
          <!-- image/ video -->
          <div class="blog-details-img mb-4">
            <?php if (!empty($blog['video_url'])): ?>
              <div class="ratio ratio-16x9 shadow-sm rounded overflow-hidden">
                <iframe src="https://www.youtube.com/embed/<?php echo $blog['video_url']; ?>" 
                  title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
              </div>
            <?php elseif (!empty($blog['image'])): ?>
              <img src="assets/images/blogs/<?php echo htmlspecialchars($blog['image']); ?>" 
                  alt="<?php echo htmlspecialchars($blog['title']); ?>" 
                  class="img-fluid rounded shadow-sm w-100" 
                  style="max-height: 500px; object-fit: cover;">
            <?php endif; ?>
          </div>
          <!-- meta -->
          <div class="blog-meta-data mb-3 d-flex align-items-center">
            <span class="badge bg-primary px-3 py-2"><?php echo htmlspecialchars($blog['category_name']); ?></span>
              <span class="ms-3 text-muted small">
                <i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($blog['created_at'])); ?>
              </span>
              <span class="ms-3 text-muted small">
                <i class="far fa-user"></i> By <?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?>
              </span>
          </div>
          <!-- title -->
          <h1 class="blog-title">
            <?php echo htmlspecialchars($blog['title']); ?>
          </h1>
          <!-- content -->
          <div class="blog-main-content text-secondary" style="font-size: 1.15rem; line-height: 1.8; text-align: justify;">
            <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
          </div>
            <!-- share -->
            <div class="share-post-area">
              <h6 class="mb-0">Share this post:</h6>
                <div class="share-links">
                  <?php $current_url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($current_url); ?>" target="_blank" class="btn btn-sm btn-outline-primary ms-2"><i class="fab fa-facebook-f"></i> Facebook</a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($current_url); ?>" target="_blank" class="btn btn-sm btn-outline-secondary ms-2"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                </div>
            </div>

            <!-- cta -->
            <div class="cta-consultation-box">
              <h2 class="text-white fw-bold mb-3">Need Custom Software Solutions?</h2>
                <p class="lead mb-4">AERONIX helps businesses scale with smart technology. Let's discuss your next project.</p>
                <a href="contact.php" class="btn btn-primary btn-lg px-5 py-3 fw-bold">Book a Free Consultation</a>
            </div>
        </article>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <aside class="sidebar-area">
          <div class="sidebar-widget">
            <form action="blog.php" method="GET" class="search-form">
              <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search insights..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                <button class="btn btn-primary" type="submit">Search</button>
              </div>
            </form>
          </div>

          <div class="sidebar-widget">
            <h4 class="mb-3 border-bottom pb-2">CATEGORIES</h4>
            <ul class="list-unstyled">
                <?php 
                $cat_stmt = $conn->query("SELECT category_name, COUNT(*) as total FROM blogs GROUP BY category_name ORDER BY total DESC");
                while($cat = $cat_stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                  <li class="mb-2 d-flex justify-content-between align-items-center">
                    <a href="blog.php?category=<?php echo urlencode($cat['category_name']); ?>" class="text-decoration-none text-dark">
                      <?php echo htmlspecialchars($cat['category_name']); ?>
                    </a>
                    <span class="badge bg-light text-dark border"><?php echo $cat['total']; ?></span>
                  </li>
                <?php endwhile; ?>
            </ul>
          </div>

          <div class="sidebar-widget">
            <h4 class="mb-3 border-bottom pb-2">RECENT POSTS</h4>
            <div class="recent-posts-list">
              <?php    
                $recent_stmt = $conn->prepare("SELECT id, title, image, created_at FROM blogs WHERE id != :curr_id ORDER BY id DESC LIMIT 3");
                $recent_stmt->execute([':curr_id' => $id]);
                while($recent = $recent_stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <div class="recent-post-item mb-3 d-flex align-items-center">
                  <div class="flex-shrink-0">
                    <img src="assets/images/blogs/<?php echo $recent['image']; ?>" alt="img" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <a href="single-blog.php?id=<?php echo $recent['id']; ?>" class="text-decoration-none text-dark fw-bold small d-block mb-1">
                      <?php echo mb_strimwidth(htmlspecialchars($recent['title']), 0, 45, "..."); ?>
                    </a>
                    <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($recent['created_at'])); ?></small>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>

          <div class="sidebar-widget">
            <h4 class="mb-3 border-bottom pb-2">POPULAR TAGS</h4>
            <div class="d-flex flex-wrap gap-2">
              <?php
                $tag_stmt = $conn->query("SELECT DISTINCT category_name FROM blogs LIMIT 8");
                while($tag = $tag_stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <a href="blog.php?category=<?php echo urlencode($tag['category_name']); ?>" class="btn btn-sm btn-outline-secondary py-1 px-3" style="font-size: 12px; border-radius: 20px;">
                  <?php echo htmlspecialchars($tag['category_name']); ?>
                </a>
              <?php endwhile; ?>
            </div>
          </div>

          <div class="sidebar-widget p-4 rounded" style="background: linear-gradient(135deg, #072650, #536488); color: white;">
            <h4 class="text-white">Why AERONIX?</h4>
            <p class="small opacity-75">We combine innovation with efficiency to deliver high-quality software products tailored to your needs.</p>
            <a href="services.php" class="btn btn-light btn-sm fw-bold">Explore Services <i class="fas fa-arrow-right ms-2"></i></a>
          </div>
        </aside>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>