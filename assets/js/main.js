// File: main.js
// Folder: grading-system/assets/js
// Description: Main JavaScript for sidebar interactions and profile menu

document.addEventListener('DOMContentLoaded', function() {
  // Profile menu toggle
  const profileBtn = document.getElementById('profileBtn');
  const profileMenu = document.querySelector('.profile-menu');
  
  if (profileBtn && profileMenu) {
    // Toggle profile menu on click
    profileBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      profileMenu.style.display = profileMenu.style.display === 'flex' ? 'none' : 'flex';
    });

    // Toggle profile menu on Enter/Space key
    profileBtn.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        e.stopPropagation();
        profileMenu.style.display = profileMenu.style.display === 'flex' ? 'none' : 'flex';
      }
    });

    // Close profile menu when clicking outside
    document.addEventListener('click', function(e) {
      if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
        profileMenu.style.display = 'none';
      }
    });

    // Prevent menu from closing when clicking inside it
    profileMenu.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  }

  // Add smooth transitions to navigation items
  const navItems = document.querySelectorAll('.nav-item');
  navItems.forEach(item => {
    item.addEventListener('mouseenter', function() {
      this.style.transform = 'translateX(5px)';
    });
    item.addEventListener('mouseleave', function() {
      if (!this.classList.contains('active')) {
        this.style.transform = '';
      }
    });
  });

  // Console log for debugging
  console.log('WMSU Grading System loaded successfully');
});
