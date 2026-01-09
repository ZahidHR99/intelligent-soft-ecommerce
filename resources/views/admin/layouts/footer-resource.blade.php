<script>
    function toggleSidebar() {
       const sidebar = document.getElementById('sidebar');
       sidebar.classList.toggle('-translate-x-full');
   }

   function toggleDropdown(menuId, arrowId) {
       const menu = document.getElementById(menuId);
       const arrow = document.getElementById(arrowId);

       // Toggle hidden class
       menu.classList.toggle('hidden');

       // Rotate arrow icon
       if (menu.classList.contains('hidden')) {
           arrow.style.transform = 'rotate(0deg)';
       } else {
           arrow.style.transform = 'rotate(90deg)';
       }
   }

   const sidebar = document.getElementById('sidebar');
   const mobileToggle = document.getElementById('mobile-menu-toggle');
   const backdrop = document.getElementById('sidebar-backdrop');

   function toggleMenu() {
       sidebar.classList.toggle('-translate-x-full');
       backdrop.classList.toggle('hidden');
   }

   mobileToggle.addEventListener('click', toggleMenu);
   backdrop.addEventListener('click', toggleMenu);
</script>
