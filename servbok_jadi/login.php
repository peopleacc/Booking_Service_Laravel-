<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="css/indexstyle2.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body>
  <!-- Login Section -->
  <div class="flex flex-col items-center justify-center min-h-screen text-center pt-20 ">
    <div class="bg-white text-black w-96 px-10 py-4 border-2 shadow-2xl rounded-xl">
      <div class="flex justify-center text-center">

      </div>


      <form action="" method="POST" class="flex flex-col">
        <h1 class="text-3xl font-bold text-black mb-8 mt-6">Login</h1>
        <div class="flex flex-col items-start justify-center w-full">


         <input type="text" name="nama"
              class="mb-6 h-12 px-4 text-black placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0  w-full focus:outline-none focus:ring-2 focus:ring-white"
            placeholder="Email" />

            <div class="relative w-full mb-6">
              <input type="password" name="password" id="password"
                class="h-12 px-4 text-black placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0  w-full focus:outline-none focus:ring-2 focus:ring-white"
                placeholder="Password" />
              <span class="absolute right-4 top-3 cursor-pointer" onclick="togglePassword()">
                <i id="eyeIcon" class="bi bi-eye"></i>
              </span>
            </div>
          </div>
          <button type="submit" name="submit"
            class="text-lg font-semibold h-10 bg-indigo-500 backdrop-blur-sm rounded-full hover:bg-indigo-600 transition duration-200">
            Login
          </button>

          <div class="flex items-center justify-center mt-4">
            <h2 class="text-base font-semibold">dont have account yet ? <a href="signup.php"
                class="mt-4 text-center text-indigo-600 hover:underline text-base font-semibold">
                Sign Up
              </a></h2>

          </div>

          <?php
session_start();

// Pastikan koneksi ke database
include 'koneksi.php';

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Inisialisasi variabel error
$salah = "";

if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $password = $_POST['password'];

  $query1 = mysqli_query($conn, "SELECT * FROM customers WHERE email='$nama'");
  $data_cus = mysqli_fetch_array($query1);

  $query2 = mysqli_query($conn, "SELECT * FROM pegawai WHERE email='$nama'");
  $data_ad = mysqli_fetch_array($query2);

  if ($data_cus && $password == $data_cus['password_customer']) {
      $_SESSION['login'] = true;
      $_SESSION['nama'] = $nama;
      echo "<script>window.location.href = 'user/dashboard-cus.php?email=$nama';</script>";
      exit();
  } elseif ($data_ad && $password == $data_ad['password_pegawai']) {
      $_SESSION['login'] = true;
      $_SESSION['nama'] = $nama;
      echo "<script>window.location.href = 'user-admin/dashboard-admin.php?email=$nama';</script>";
      exit();
  } elseif ($data_cus || $data_ad) {
      // Jika akun ditemukan tapi password salah
      $salah = " Password atau username salah!";
  } else {
      // Jika user tidak ditemukan sama sekali
      $salah = " Password atau username salah!";
  }
}
?>

          <?php if (!empty($salah)) { ?>
            <p class="text-red-500 text-center mt-2"><?php echo $salah; ?></p>
          <?php } ?>
        </form>
      </div>
    </div>

    <script>
function togglePassword() {
  const passwordInput = document.getElementById('password');
  const eyeIcon = document.getElementById('eyeIcon');
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    eyeIcon.classList.remove('bi-eye');
    eyeIcon.classList.add('bi-eye-slash');
  } else {
    passwordInput.type = 'password';
    eyeIcon.classList.remove('bi-eye-slash');
    eyeIcon.classList.add('bi-eye');
  }
}
</script>
  </body>

</html>