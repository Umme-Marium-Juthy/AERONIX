   </div> 
   <footer style="text-align: center; padding: 20px; color: #94a3b8; font-size: 14px;">
    &copy; <?php echo date('Y'); ?> <strong>AERONIX</strong>. All rights reserved.
   </footer>
</div> 
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    // Toggle the sidebar and overlay visibility
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

function toggleProfileDropdown() {
    document.getElementById('profileDropdown').classList.toggle('show');
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.closest('.admin-profile-container')) {
        const dropdown = document.getElementById('profileDropdown');
        if (dropdown.classList.contains('show')) {
            dropdown.classList.remove('show');
        }
    }
}
</script>

</body>
</html>