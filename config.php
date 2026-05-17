<?php
/**
 * AERONIX Project Configuration
 * This file contains essential configuration settings for the AERONIX project, including database connection parameters and global constants.
 */

// 1. Base URL Configuration
if (!defined('BASE_URL')) {
    // Check protocol (http or https)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    
    // Get host name (e.g., localhost or yourdomain.com)
    $host = $_SERVER['HTTP_HOST'];
    
    /**
     * The project is located directly in the htdocs folder, so use "/".
     * If the project is in a subfolder (e.g., AERONIX), use that folder name.
     */
    $project_name = "/AERONIX/"; 
    
    define('BASE_URL', $protocol . $host . $project_name);
}

// 2. File Path Configuration (Server Directory Path)
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__ . '/');
}

/**
 * Note:These constants are crucial for maintaining consistent paths and URLs throughout the project.
 * - BASE_URL is used for linking resources in HTML (like CSS, JS, Images) and for creating links in the browser.
 * - ROOT_PATH is used for including files in PHP (like includes/db.php) and for server-side file operations.
 */
?>