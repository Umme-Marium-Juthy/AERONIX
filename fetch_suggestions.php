<?php
// 1. Database connection include
include_once('includes/db.php');

if (isset($_POST['query']) && !empty(trim($_POST['query']))) {
    $search = trim($_POST['query']);
    $searchTerm = "%$search%";
    
    // Spelling correction (Simple Fuzzy Search)
    $shortSearch = substr($search, 0, 3) . "%";

    try {
        // 2. SQL query with UNION to search in both services and products tables
        // Here we are selecting the title and a type (service or product) to differentiate results in the frontend
        $sql = "SELECT title, 'service' as type FROM services WHERE title LIKE :q OR title LIKE :shortQ
                UNION 
                SELECT title, 'product' as type FROM products WHERE title LIKE :q OR title LIKE :shortQ
                LIMIT 6";
        
        $stmt = $conn->prepare($sql);
        
        // 3. Execute the query with all parameters
        $stmt->execute([
            'q' => $searchTerm, 
            'shortQ' => $shortSearch
        ]);
        
        $results = $stmt->fetchAll();

        if ($results) {
            foreach ($results as $row) {
                // Set icon based on type
                $icon = ($row['type'] == 'service') ? 'fa-cog' : 'fa-box';
                $title = htmlspecialchars($row['title']);
                
                // Call the selectItem function in script.js
                echo "<div class='suggestion-item' onclick=\"selectItem('$title')\">";
                echo "<i class='fa $icon' style='margin-right: 10px; color: #38bdf8;'></i>";
                echo $title;
                echo "</div>";
            }
        } else {
            echo "<div class='suggestion-item' style='color: #94a3b8;'>No matches found...</div>";
        }
    } catch (PDOException $e) {
        // Error handling
    
    }
}
?>