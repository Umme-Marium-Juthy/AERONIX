<?php
// session_start(); 

// 1. Authentication Check
require_once '../includes/db.php'; 

// Security Check: 
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Profile Data Fetching
if (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $admin_id]);
    $user = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #0f172a;
            --sidebar-width: 260px; 
            --accent-color: #38bdf8;
        }
        
        body { 
            margin: 0; 
            font-family: 'Inter', sans-serif; 
            background: #f1f5f9; 
            display: flex; 
            min-height: 100vh;
        }
        
        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary-bg);
            color: white;
            height: 100vh;
            position: fixed; 
            top: 0;
            left: 0;
            overflow-y: auto; 
            z-index: 1000;
        }
        
        .sidebar h2 { 
            text-align: center; 
            color: var(--accent-color); 
            margin-bottom: 30px; 
            letter-spacing: 2px; 
        }
        
        .nav-links { 
            list-style: none; 
            padding: 0; 
        }
        .nav-links li { 
            /*padding: 12px 25px; */
            padding: 5px 20px;
            transition: 0.3s; 
        }
        .nav-links li:hover { background: #334155; }

        .nav-links a { 
            color: #94a3b8;
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            color: #94a3b8; 
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover { 
            background: #1e293b; 
            color: var(--accent-color);
            transform: translateX(5px); 
        }

        .nav-links li.active a {
            background: var(--accent-color);
            color: #0f172a;
            font-weight: 600;
        }
        .nav-links a i { width: 20px; }

        /* Top Bar Styling */
        /* Main Content Styling  */
        .main-content { 
          margin-left: var(--sidebar-width);
          flex: 1; 
          width: calc(100% - var(--sidebar-width)); 
          min-height: 100vh;
          display: flex;
          flex-direction: column;
        }

        .content-body {
          padding: 30px;
          flex: 1; 
        }
        
        .top-bar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            width: 100%;
            box-sizing: border-box;
        }
        
        .admin-profile-container {
    position: relative;
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 8px;
    transition: 0.3s;
}

.admin-profile:hover { background: #f1f5f9; }

/* Dropdown Main Styling */
.profile-dropdown {
    position: absolute;
    top: 50px;
    right: 0;
    width: 220px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    display: none;
    z-index: 2000;
    padding: 10px 0;
    border: 1px solid #e2e8f0;
}

.profile-dropdown.show { display: block; animation: fadeIn 0.2s ease; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.dropdown-header { padding: 10px 20px; display: flex; flex-direction: column; }
.dropdown-header small { color: #64748b; }

.profile-dropdown hr { border: 0; border-top: 1px solid #f1f5f9; margin: 5px 0; }

.profile-dropdown a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    color: #475569;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
}

.profile-dropdown a:hover { background: #f8fafc; color: var(--accent-color); }

.logout-link { color: #ef4444 !important; }
.logout-link:hover { background: #fee2e2 !important; }

.badge {
    background: #38bdf8;
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    margin-left: auto;
}
        .admin-profile img {
            width: 35px; 
            height: 35px; 
            border-radius: 50%; 
            object-fit: cover; 
        }
        
        .logout-btn { 
            background: #fee2e2; 
            color: #ef4444; 
            padding: 5px 12px; 
            border-radius: 5px; 
            text-decoration: none; 
            font-size: 14px;
            font-weight: 600;
        }

/* Mobile Drawer Effect */
@media (max-width: 992px) {
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px; 
        height: 100vh;
        z-index: 1001;
        transform: translateX(-100%); 
        transition: transform 0.3s ease-in-out;
        display: block !important;
    }

    /* When the sidebar is active */
    .sidebar.active {
       transform: translateX(0);
    }

    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }

    /* Mobile Top Bar hamburger menu */
    .menu-toggle {
        display: block !important;
        font-size: 24px;
        cursor: pointer;
        color: var(--primary-bg);
        margin-right: 15px;
    }
}

.menu-toggle { display: none; }

.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
}
.sidebar-overlay.active { 
    display: block !important;
}

/*@media (max-width: 576px) {
    .sidebar {
        display: block;
    }
    .main-content {
        margin-left: 0;
        width: 100%;
    }
}*/
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <div class="sidebar" id="mainSidebar">
        <div style="padding: 10px 20px; border-bottom: 1px solid #334155; margin-bottom: 20px;">
           <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: var(--accent-color);">AERONIX</h2>
           <small style="color: #64748b; font-size: 10px; text-transform: uppercase; letter-spacing: 1px;">Smart Software Solutions</small>
        </div>

        <ul class="nav-links">
          <li><a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>

          <li><a href="manage-services.php"><i class="fas fa-layer-group"></i> Our Services</a></li>
          <li><a href="manage-portfolio.php"><i class="fas fa-laptop-code"></i> Project Portfolio</a></li>
        
          
          <li><a href="inquiries.php"><i class="fas fa-envelope-open-text"></i> Client Inquiries</a></li>
          <li><a href="manage-news.php"><i class="fas fa-blog"></i> Tech Blog / News</a></li>

          <li><a href="users.php"><i class="fas fa-user-tie"></i> Client & Team List</a></li>
          <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>

          <li style="margin-top: 20px; border-top: 1px solid #334155; padding-top: 10px;">
            <a href="settings.php"><i class="fas fa-cog"></i> System Settings</a>
          </li>
          <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Live Preview</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <div style="display: flex; align-items: center;">
             <i class="fas fa-bars menu-toggle" onclick="toggleSidebar()"></i>
        
             <div class="breadcrumb">
                <span style="color: #64748b;">Pages /</span> <strong>Dashboard</strong>
             </div>
            </div>
        
          <div class="admin-profile-container">
            <div class="admin-profile" onclick="toggleProfileDropdown()">
              <img src="<?php echo !empty($user['profile_pic']) ? '../uploads/profile/'.$user['profile_pic'] : 'https://ui-avatars.com/api/?name='.$_SESSION['admin_name']; ?>" alt="Admin">
              <i class="fas fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
            </div>

            <div class="profile-dropdown" id="profileDropdown">
               <div class="dropdown-header">
                <strong><?php echo $_SESSION['admin_name']; ?></strong>
                <small>Administrator</small>
              </div>
              <hr>
              <a href="edit-profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
              <a href="inbox.php"><i class="fas fa-envelope"></i> Inbox <span class="badge">3</span></a>
              <a href="notifications.php"><i class="fas fa-bell"></i> Notifications</a>
              <hr>
              <a href="../actions/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
          </div>
        </div>
        <div class="content-body" style="padding: 30px;">
