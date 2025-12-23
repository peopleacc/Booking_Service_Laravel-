
<?php include("../session.php"); ?>
<nav class="fixed top-0 left-0 w-full z-50 backdrop-blur-sm shadow-md ">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="text-xl font-bold text-white">
          <h2>Bengkel 21</h2>
        </div>
        <div class="hidden md:flex space-x-6">
         \ <button id="user-menu" class="flex items-center text-white focus:outline-none">
            <h1 class="mx-2 text-white hover:text-gray-200"><?php echo $data_cus['nama_customer'] ?></h1>
            <img src="../asset/R.png" class="w-8 h-8 mr-2 rounded-full" alt="User Image">
            <h1 class="text-white hover:text-gray-200"><i class=" h-2 bi bi-chevron-down"></i></h1>
        </button>
         <div id="dropdown" class="absolute right-44 mt-8 w-40 bg-white border rounded-md shadow-lg origin-top transition-all duration-300 transform scale-y-0 opacity-0 hidden z-10">
            <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Setting</a>
            <a href="../login.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Logout</a>
        </div>
        </div>
      </div>
    </div>
  </nav>
<script>  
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
