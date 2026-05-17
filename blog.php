<?php
include 'includes/db.php'; 
include 'includes/header.php'; 

// 1. Variable Initialization
$blogs = []; 
$total_rows = 0;
$total_pages = 0;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// 2. Pagination (6 posts per page)
$limit = 6; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// 3. Query Creation
$sql_part = " FROM blogs WHERE 1=1"; 
$params = [];

if (!empty($search)) {
    $sql_part .= " AND (title LIKE :search OR content LIKE :search OR category_name LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($category)) {
    $sql_part .= " AND category_name = :category";
    $params[':category'] = $category;
}

try {
    // Total data count
    $stmt_count = $conn->prepare("SELECT COUNT(*) " . $sql_part);
    $stmt_count->execute($params);
    $total_rows = $stmt_count->fetchColumn();
    $total_pages = ceil($total_rows / $limit);

    // Final data fetching
    $blog_sql = "SELECT * " . $sql_part . " ORDER BY id DESC LIMIT :limit OFFSET :offset";
    $stmt_blogs = $conn->prepare($blog_sql);
    
    // Parameter binding
    foreach ($params as $key => $val) {
        $stmt_blogs->bindValue($key, $val);
    }
    $stmt_blogs->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt_blogs->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt_blogs->execute();
    $blogs = $stmt_blogs->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
}
?>

<style>
  /* ===============================
    AERONIX BLOG PAGE STYLE
   =============================== */

   /* --- Blog Hero Section Start --- */
    .aeronix-blog-hero {
      padding: 70px 0;
      text-align: center;
      background-image: url(https://www.manzanabd.com/assets/images/1648110638breadpng.png);
      background-position: center center;
      background-size: cover;
      position: relative;
    }
    .aeronix-blog-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.5);
    }

    /* --- Hero Content --- */
    .aeronix-blog-hero h1 {
      font-size: 38px;
      color: #ffffff;
      margin-bottom: 8px;
      padding-top: 50px;
    }

    .aeronix-blog-hero p {
      color: #f5f0f0;
      position: relative;
      z-index: 2;
    }
    /* --- Blog Hero Section End --- */

    /* --- Main Blog Layout Start --- */
    .aeronix-blog {
      padding: 80px 0;
      background: #ffffff !important;  
    }

    /* Container */
    .aeronix-blog .aeronix-container {
      width: 1200px;
      max-width: 95%;
      margin: auto;
    }

    /* Layout */
    .aeronix-blog .blog-wrapper {
      display: flex;
      gap: 50px;
    }

    /* --- SIDEBAR START --- */
    .aeronix-blog .blog-sidebar {
      width: 28%;
    }
    .main-sidebar-container {
      background: #f8f8f8;
      padding: 25px;
      border: 1px solid #eee;
      border-radius: 5px;
    }
    .sidebar-section {
      margin-bottom: 35px;
    }

    .sidebar-section h3 {
        font-size: 18px;
        font-weight: 700;
        color: #111;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 20px;
        text-transform: uppercase;
        text-align: left;
    }
    .sidebar-section h3::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -1px; 
      width: 50px;
      height: 3px;
      background: #000;
    }

    /* Search Box */
    .aeronix-search-form {
      width: 100%;
    }
    .search-wrapper {
      display: flex;
      position: relative;
      border: 1px solid #e5e5e5;
      background: #f9f9f9;
      border-radius: 4px;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .search-wrapper:focus-within {
      border-color: #86b7fe;
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .search-wrapper input {
      width: 100%;
      height: 30px;
      border: none;
      padding: 0 50px 0 15px;
      background: transparent;
      outline: none;
    }
    .search-wrapper button {
      position: absolute;
      right: 0;
      top: 0;
      width: 46px;
      height: 46px;
      border: none;
      background: transparent;
      cursor: pointer;
      font-size: 16px;
    }

    /* Lists and Tags */
    .sidebar-list, .recent-posts {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .sidebar-list li, .recent-posts li {
      padding: 10px 0;
      border-bottom: 1px solid #f1f1f1;
    }
    .sidebar-list li a, .recent-posts li a {
      text-decoration: none;
      color: #555;
      transition: 0.3s;
    }
    .sidebar-list li a:hover, .recent-posts li a:hover {
      color: #0d6efd;
    }
    .post-date {
      display: block;
      font-size: 12px;
      color: #888;
      margin-top: 5px;
    }
    .tags-container a {
      display: inline-block;
      padding: 6px 12px;
      background: #f5f5f5;
      color: #111;
      text-decoration: none;
      font-size: 13px;
      margin: 0 5px 8px 0;
      border: 1px solid #d4d0d0;
      border-radius: 3px;
      transition: 0.3s;
    }
    .tags-container a:hover {
      background: #0d6efd;
      color: #fff;
      border-color: #0d6efd;
    }
    /* --- SIDEBAR END --- */

    /* --- Blog Content Area --- */
    .aeronix-blog .blog-content {
      width: 70%;
      display: flex;
      flex-direction: column;
    }

    .aeronix-blog .blog-card {
      display: flex;
      gap: 30px;
      /*align-items: center;*/
      align-items: flex-start;
      padding-bottom: 40px;
    }
   .blog-media iframe, .blog-media img {
      width: 340px;
      height: auto; 
      object-fit: cover;
      border-radius: 8px;
    }
    .blog-info {
      display: flex;
      flex-direction: column;
      justify-content: flex-start; 
    }
    .aeronix-blog .blog-info h2 {
      font-size: 30px;
      margin-bottom: 12px;
      color: #111;
      font-weight: normal;
      margin-top: 0;
      line-height: 1.2;
    }

    .aeronix-blog .blog-info p {
      font-size: 15px;
      color: #555;
      margin-bottom: 15px;
      line-height: 1.6;
    }

    .aeronix-blog .blog-info .date {
      font-size: 12px;
      color: #888;
    }

    /* ===============================
    AERONIX PAGINATION STYLE START
    =============================== */

    .aeronix-pagination {
      gap: 10px;
      display: flex;
    }

    .aeronix-pagination .page-item {
      list-style: none;
    }

    .aeronix-pagination .page-link {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      border: 1px solid #e5e5e5;
      background: #ffffff;
      color: #111;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    /* Hover */
    .aeronix-pagination .page-item:not(.active):not(.disabled) .page-link:hover {
      background: #0d6efd;
      color: #ffffff;
      border-color: #0d6efd;
    }

    /* Active */
    .aeronix-pagination .page-item.active .page-link {
      background: #111;
      color: #ffffff;
      border-color: #111;
    }

    /* Disabled */
    .aeronix-pagination .page-item.disabled .page-link {
      opacity: 0.4;
      cursor: not-allowed;
    }
    /* ===============================
    AERONIX PAGINATION STYLE END
    =============================== */

    /* Responsive */
    @media (max-width: 992px) {

        .aeronix-blog .blog-wrapper {
         flex-direction: column;
        }

        .aeronix-blog .blog-sidebar,
        .aeronix-blog .blog-content {
          width: 100%;
        }

        .aeronix-blog .blog-card {
          flex-direction: column;
          align-items: flex-start;
        }

        .aeronix-blog .blog-card img {
          width: 100%;
         height: auto;
        }
    }
</style>

<!-- Blog Hero Section Start -->
<section class="aeronix-blog-hero">
    <div class="aeronix-container">
        <h1>Blog</h1>
        <p>Home / Blog</p>
    </div>
</section>
<!-- Blog Hero Section End -->

<!-- Main Blog Layout Start -->
<section class="aeronix-blog">
    <div class="aeronix-container blog-wrapper">
        
        <!-- Sidebar Start-->
        <aside class="blog-sidebar">
            <div class="main-sidebar-container"> 
              <div class="sidebar-section">
                <form action="blog.php" method="GET" class="aeronix-search-form">
                  <div class="search-wrapper">
                    <input type="text" name="search" placeholder="Search Here" value="<?php echo htmlspecialchars($search); ?>" required>
                      <button type="submit" name="submit"><i class="flaticon-search"></i>🔍</button>
                  </div>
                </form>
              </div>

              <div class="sidebar-section">
                <h3>CATEGORIES</h3>
                <ul class="sidebar-list">
                  <?php
                    $cat_stmt = $conn->query("SELECT category_name, COUNT(*) as total FROM blogs GROUP BY category_name");
                       while($cat = $cat_stmt->fetch(PDO::FETCH_ASSOC)):
                  ?>
                  <li>
                    <a href="blog.php?category=<?php echo urlencode($cat['category_name']); ?>"> 
                      <?php echo htmlspecialchars($cat['category_name']); ?> (<?php echo $cat['total']; ?>) 
                    </a>
                  </li>
                  <?php endwhile; ?>
                </ul>
              </div>

              <div class="sidebar-section">
                <h3>RECENT POST</h3>
                <ul class="recent-posts">
                  <?php
                    $recent_stmt = $conn->query("SELECT id, title, created_at FROM blogs ORDER BY id DESC LIMIT 4");
                      while($recent = $recent_stmt->fetch(PDO::FETCH_ASSOC)):
                  ?>
                  <li> 
                    <a href="single-blog.php?id=<?php echo $recent['id']; ?>">
                      <?php echo mb_strimwidth($recent['title'], 0, 40, "..."); ?>
                    </a>
                    <span class="post-date"><?php echo date('M d, Y', strtotime($recent['created_at'])); ?></span>
                  </li>
                    <?php endwhile; ?>
                </ul>
              </div>

              <div class="sidebar-section border-0">
                <h3>TAGS</h3>
                <div class="tags-container">
                  <?php
                    $tag_stmt = $conn->query("SELECT DISTINCT category_name FROM blogs LIMIT 8");
                      while($tag = $tag_stmt->fetch(PDO::FETCH_ASSOC)):
                  ?>
                  <a href="blog.php?category=<?php echo urlencode($tag['category_name']); ?>">
                    <?php echo htmlspecialchars($tag['category_name']); ?>
                  </a>
                  <?php endwhile; ?>
                </div>
              </div>
            </div> 
        </aside>
        <!-- Sidebar End-->

        <!-- Blog Posts -->
        <div class="blog-content">
            <?php if (count($blogs) > 0): ?>
                <?php foreach ($blogs as $row): ?>
                    <div class="blog-card">

                       <div class="blog-media"> <!-- image/ video -->
                           <!-- video -->
                           <?php if (!empty($row['video_url'])): ?> 
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/<?php echo $row['video_url']; ?>" 
                                    style="width:100%; height:200px; border:none;" allowfullscreen></iframe>
                                </div>
                            <!-- image -->
                            <?php else: ?>
                                <img src="assets/images/blogs/<?php echo htmlspecialchars($row['image']); ?>" 
                                onerror="this.src='https://via.placeholder.com/340x220?text=No+Image+Found';" 
                                 alt="Blog Image">
                            <?php endif; ?>
                        </div>
                
                        <div class="blog-info">
                            <h2>
                                <a href="single-blog.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:inherit;">
                                   <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                            </h2>
                            <p>
                                <?php 
                                 $clean_text = strip_tags($row['content']);
                                  echo mb_strimwidth($clean_text, 0, 160, "..."); 
                                ?>
                            </p>
                            <span class="date">
                                <?php echo date('M d - Y', strtotime($row['created_at'])); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                  Sorry, no blog posts found matching your criteria.
                </div>
            <?php endif; ?>

            <!-- Pagination Start-->
            <?php if ($total_pages > 1): ?> 
                <div class="aeronix-pagination-wrapper d-flex justify-content-center align-items-center pt-4">
                    <nav aria-label="Blog Pagination">
                        <ul class="pagination aeronix-pagination">
                
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">‹</a>
                            </li>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">
                                       <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">›</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
            <!-- Pagination End-->
        </div>
        <!-- Blog Posts End-->
    </div>
</section>
<!-- Main Blog Layout End-->

<?php include 'includes/footer.php'; ?>