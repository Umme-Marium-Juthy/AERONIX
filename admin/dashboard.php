<?php
session_start();
require_once '../includes/db.php';
include('../includes/admin-header.php'); 

// Dynamic Data Fetching for Dashboard Metrics
try {
    // Total Active Users
    $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    
    $total_projects = $conn->query("SELECT COUNT(*) FROM news")->fetchColumn();
    
    // Client Inquiries - Assuming there's a table named 'contact_messages' with a 'status' column
    // $total_inquiries = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE status='pending'")->fetchColumn();
    $total_inquiries = 5; // Dummy value for now, replace with actual query when the table is ready
} catch (PDOException $e) {
    $total_users = $total_projects = $total_inquiries = 0;
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4" style="color: #1e293b; font-weight: 700;">AERONIX Insights</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px;">
                
                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border-bottom: 4px solid #38bdf8;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #64748b; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; font-size: 12px;">Active Clients</p>
                            <h3 style="margin: 0; font-size: 32px; color: #1e293b;"><?php echo $total_users; ?></h3>
                        </div>
                        <div style="background: #e0f2fe; padding: 15px; border-radius: 12px;">
                            <i class="fas fa-users" style="font-size: 24px; color: #38bdf8;"></i>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border-bottom: 4px solid #10b981;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #64748b; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; font-size: 12px;">Live Projects</p>
                            <h3 style="margin: 0; font-size: 32px; color: #1e293b;"><?php echo $total_projects; ?></h3>
                        </div>
                        <div style="background: #dcfce7; padding: 15px; border-radius: 12px;">
                            <i class="fas fa-code-branch" style="font-size: 24px; color: #10b981;"></i>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border-bottom: 4px solid #f59e0b;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p style="color: #64748b; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; font-size: 12px;">New Inquiries</p>
                            <h3 style="margin: 0; font-size: 32px; color: #1e293b;"><?php echo $total_inquiries; ?></h3>
                        </div>
                        <div style="background: #fef3c7; padding: 15px; border-radius: 12px;">
                            <i class="fas fa-envelope-open-text" style="font-size: 24px; color: #f59e0b;"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div style="margin-top: 40px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                <h5 style="color: #1e293b; font-weight: 600; margin-bottom: 20px;">Management Console</h5>
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    <a href="manage-news.php" style="background: #38bdf8; color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 500; transition: 0.3s;" onmouseover="this.style.background='#0ea5e9'" onmouseout="this.style.background='#38bdf8'">
                        <i class="fas fa-plus-circle"></i> Add Showcase Project
                    </a>
                    <a href="inquiries.php" style="background: #f1f5f9; color: #1e293b; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 500; border: 1px solid #e2e8f0; transition: 0.3s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                        <i class="fas fa-headset"></i> View Client Requests
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include('../includes/admin-footer.php'); ?>