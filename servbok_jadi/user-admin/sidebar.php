<!--session_start(); -->
<?php include("../session.php"); ?>



<!-- Navbar -->
<nav class="fixed top-0 left-0 w-full z-50 backdrop-blur-sm shadow-md ">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="text-xl font-bold text-white">
        <h2>Bengkel 21</h2>
      </div>
      <div class="hidden md:flex space-x-6">
        <button id="user-menu" class="flex items-center text-white focus:outline-none">
          <h1 class="mx-2 text-white hover:text-gray-200"><?php echo $data_adm['nama'] ?></h1>
          <img src="../asset/R.png" class="w-8 h-8 mr-2 rounded-full" alt="User Image">
          <h1 class="text-white hover:text-gray-200"><i class=" h-2 bi bi-chevron-down"></i></h1>
        </button>
        <div id="dropdown"
          class="absolute right-44 mt-8 w-40 bg-white border rounded-md shadow-lg origin-top transition-all duration-300 transform scale-y-0 opacity-0 hidden z-10">
          <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Setting</a>
          <a href="../login.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Logout</a>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div id="sidebar"
  class="fixed top-16 left-0 h-full w-64 bg-white shadow-lg border-r border-gray-200 z-40 transform -translate-x-full transition-transform duration-300 ease-in-out">
  <div class="flex flex-col h-full">
    <div class="flex items-center justify-between p-4 border-b">
      <span class="font-bold text-lg">Menu</span>
      <button id="sidebar-close" class="text-gray-600 hover:text-red-500 focus:outline-none">
        <i class="bi bi-x-lg text-xl"></i>
      </button>
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard-admin.php?email=<?php echo $data_adm['email'] ?>"
        class="block px-4 py-2 rounded hover:bg-blue-100">Dashboard</a>
      <a href="booking-langsung.php?email=<?php echo $data_adm['email'] ?>"
        class="block px-4 py-2 rounded hover:bg-blue-100">Booking Langsung</a>
      <a href="kelola-antrian.php?email=<?php echo $data_adm['email'] ?>"
        class="block px-4 py-2 rounded hover:bg-blue-100">Kelola antrian</a>
      <a href="#" class="block px-4 py-2 rounded hover:bg-blue-100">mekanik</a>
      <a href="#" class="block px-4 py-2 rounded hover:bg-blue-100">Jenis Service</a>
      <a href="#" class="block px-4 py-2 rounded hover:bg-blue-100">Laporan</a>
    </nav>
  </div>
</div>
<button
  class="fixed bottom-6 left-6 z-50 bg-blue-600 text-white p-3 rounded-full shadow-lg focus:outline-none transition hover:bg-blue-700"
  style="display: block;">
  <i id="sidebar-open" class="bi bi-list text-2xl"></i>
</button>
<script>
  const sidebar = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebar-toggle'); // tombol di navbar (mobile)
  const sidebarOpenIcon = document.getElementById('sidebar-open'); // SVG icon
  const sidebarClose = document.getElementById('sidebar-close');
  const sidebarOpenBtn = sidebarOpenIcon.parentElement; // tombol <button>

  function openSidebar() {
    sidebar.classList.remove('-translate-x-full');
    sidebar.classList.add('translate-x-0');
    sidebarOpenBtn.style.display = 'none';
  }
  function closeSidebar() {
    sidebar.classList.remove('translate-x-0');
    sidebar.classList.add('-translate-x-full');
    sidebarOpenBtn.style.display = 'block';
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', openSidebar);
  }
  if (sidebarOpenIcon) {
    sidebarOpenIcon.addEventListener('click', openSidebar);
  }
  if (sidebarClose) {
    sidebarClose.addEventListener('click', closeSidebar);
  }

  document.addEventListener('click', (e) => {
    if (
      !sidebar.contains(e.target) &&
      e.target !== sidebarOpenIcon &&
      (!sidebarToggle || e.target !== sidebarToggle) &&
      sidebar.classList.contains('translate-x-0')
    ) {
      closeSidebar();
    }
  });
  const userMenuBtn = document.getElementById('user-menu');
  const dropdown = document.getElementById('dropdown');

  userMenuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    dropdown.classList.toggle('hidden');
    setTimeout(() => {
      dropdown.classList.toggle('scale-y-0');
      dropdown.classList.toggle('opacity-0');
      dropdown.classList.toggle('scale-y-100');
      dropdown.classList.toggle('opacity-100');
    }, 10);
  });

  document.addEventListener('click', (e) => {
    if (!userMenuBtn.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.add('scale-y-0');
      dropdown.classList.remove('scale-y-100');
      dropdown.classList.add('opacity-0');
      dropdown.classList.remove('opacity-100');
      setTimeout(() => {
        dropdown.classList.add('hidden');
      }, 300);
    }
  });
</script>
<style>
  #dropdown.scale-y-100 {
    transform: scaleY(1);
    opacity: 1;
  }

  #dropdown.scale-y-0 {
    transform: scaleY(0);
    opacity: 0;
  }

  #dropdown {
    transition: transform 0.3s, opacity 0.3s;
  }
</style>
</script>