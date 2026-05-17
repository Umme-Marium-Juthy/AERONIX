<?php 
include_once('config.php'); 
include_once('includes/db.php');

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search_term = trim($_GET['query']);
    
    // 1. Check for exact match in services table
    $stmt_exact = $conn->prepare("SELECT link FROM services WHERE title = :title LIMIT 1");
    $stmt_exact->execute(['title' => $search_term]);
    $exactMatch = $stmt_exact->fetch();

    if ($exactMatch && !empty($exactMatch['link'])) {
        // 2. Redirect to the exact match page
        header("Location: " . $exactMatch['link']);
        exit();
    }
}

// 3. If no exact match, perform a broader search
include_once('includes/header.php'); 
?>
<!-- Search Result Page Start -->
<main class="search-result-page" style="padding: 100px 0 50px; min-height: 80vh; background: #f8fafc;">
    <div class="container">
        <div class="search-info" style="margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px;">
            <h2 style='color: #0f172a;'>Search Results for: <span style='color: #38bdf8;'> "<?php echo htmlspecialchars($search_term); ?>"</span></h2>
            <p style='color: #64748b;'>Found <?php echo $count; ?> results</p>
        </div>

        <div class="results-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px;">
            <?php
            if ($count > 0) {
                foreach ($results as $row) {
                    ?>
                    <div class="result-card" style="background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <h3 style="color: #0f172a; margin-bottom: 10px;"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p style="color: #475569; font-size: 14px; line-height: 1.6;">
                            <?php echo substr(strip_tags($row['description']), 0, 150) . '...'; ?>
                        </p>
                        <a href="service-details.php?id=<?php echo $row['id']; ?>" style="display: inline-block; margin-top: 15px; color: #38bdf8; text-decoration: none; font-weight: 600;">
                            Read More →
                        </a>
                    </div>
                    <?php
                }
            } else {
                echo "<div style='text-align: center; padding: 50px; width: 100%; grid-column: 1 / -1;'>
                        <h3 style='color: #64748b; margin-top: 20px;'>No results found. Please try different keywords.</h3>
                        <a href='index.php' style='color: #38bdf8;'>Back to Home</a>
                      </div>";
            }
            ?>
        </div>
    </div>
</main>
<!-- Search Result Page End -->

<?php 
include_once('includes/footer.php'); 
?>