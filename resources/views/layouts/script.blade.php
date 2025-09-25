   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script>
       function showPage(pageId, clickedLink) {
           // 1. Hide all pages and show the requested page
           const pages = document.querySelectorAll('.page-content');
           pages.forEach(page => {
               page.classList.remove('active');
               page.style.display = 'none'; // Ensure pages are fully hidden
           });
           document.getElementById(pageId).style.display = 'block';
           document.getElementById(pageId).classList.add('active');

           // 2. Update active state for both sidebars
           const navLinks = document.querySelectorAll('.sidebar .nav-link, #sidebarOffcanvas .nav-link');
           navLinks.forEach(link => link.classList.remove('active'));

           // Find and activate the link in both sidebars
           // This is necessary because the offcanvas and desktop sidebar are separate elements
           const selector = `.nav-link[onclick*="${pageId}"]`;
           const desktopLink = document.querySelector(`#desktop-sidebar-nav ${selector}`);
           const mobileLink = document.querySelector(`#mobile-sidebar-nav ${selector}`);

           if (desktopLink) desktopLink.classList.add('active');
           if (mobileLink) mobileLink.classList.add('active');

           // Optional: Close the offcanvas on mobile devices after selection
           if (window.innerWidth < 992) {
               const offcanvasElement = document.getElementById('sidebarOffcanvas');
               const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
               if (offcanvas) {
                   offcanvas.hide();
               }
           }
       }

       document.addEventListener('DOMContentLoaded', function() {
           // Set up initial state
           showPage('dashboard', null);

           // Hide the desktop sidebar on smaller screens initially
           function adjustLayout() {
               const wrapper = document.querySelector('.content-wrapper');
               if (window.innerWidth >= 992) {
                   // Desktop view
                   wrapper.style.marginLeft = '250px';
                   document.querySelector('.sidebar').classList.add('d-lg-flex');
                   document.querySelector('.sidebar').classList.remove('d-none');
               } else {
                   // Mobile view
                   wrapper.style.marginLeft = '0';
                   document.querySelector('.sidebar').classList.remove('d-lg-flex');
                   document.querySelector('.sidebar').classList.add('d-none');
               }
           }

           adjustLayout();
           window.addEventListener('resize', adjustLayout);


       });

   </script>
