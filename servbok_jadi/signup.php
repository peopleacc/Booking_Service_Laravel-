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
                <h1 class="text-3xl font-bold text-black mb-8 mt-6">Sign Up</h1>
                <div class="flex flex-col items-start justify-center w-full">

                    <input type="text" name="email"
                        class="mb-6 h-12 px-4 text-black  placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0  w-full focus:outline-none focus:ring-2 focus:ring-white"
                        placeholder="Email" />
                    <input type="text" name="nama"
                        class="mb-6 h-12 px-4 text-black  placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0  w-full focus:outline-none focus:ring-2 focus:ring-white"
                        placeholder="Nama" />
                    <!-- Password Input dengan Show/Hide -->
                    <div class="relative w-full mb-6">
                        <input type="password" name="password" id="password"
                            class="h-12 px-4 text-black placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0 w-full focus:outline-none focus:ring-2 focus:ring-white pr-12"
                            placeholder="Password"
                            pattern="^(?=.*[A-Z])(?=.*\d).+$"
                            title="Password harus mengandung minimal satu huruf besar dan satu angka!"
                            required
                        />
                        <button type="button" onclick="togglePassword('password', this)" class="absolute right-2 top-3 text-gray-500">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="relative w-full mb-6">
                        <input type="password" name="password2" id="password2"
                            class="h-12 px-4 text-black placeholder-blue border border-blue-500 border-y-1 border-t-0 border-x-0 w-full focus:outline-none focus:ring-2 focus:ring-white pr-12"
                            placeholder="Konfirmasi Password"
                            required
                        />
                        <button type="button" onclick="togglePassword('password2', this)" class="absolute right-2 top-3 text-gray-500">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                 <button type="submit" name="submit"
            class="text-lg font-semibold h-10 bg-indigo-500 backdrop-blur-sm rounded-full hover:bg-indigo-600 transition duration-200">
            Sign Up
        </button>

              
       
       

        <?php
        include 'koneksi.php';

        $salah = "";

        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $password = $_POST['password'];
            $password2 = $_POST['password2'];
            $email = $_POST['email'];



            if (empty($nama) || empty($password) || empty($email)) {
                $salah = "Semua field harus diisi!";
            } elseif ($password !== $password2) {
                $salah = "Password tidak cocok!";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $salah = "Format email tidak valid!";
            } elseif (strlen($password) < 8) {
                $salah = "Password harus minimal 8 karakter!";
            }
            // Validasi password: minimal 1 angka dan 1 huruf besar
            elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $salah = "Password harus mengandung minimal satu huruf besar dan satu angka!";
            } elseif (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
                $salah = "Email harus menggunakan domain @gmail.com";
            } else {
                // Proses simpan ke database, contoh:
                $query = "INSERT INTO customers (nama_customer, email, password_customer) VALUES ('$nama','$email','$password')";
                if (mysqli_query($conn, $query)) {
                    echo "<script>alert('Registrasi berhasil!'); window.location.href = 'login.php';</script>";
                    exit();
                } else {
                    $salah = "Registrasi gagal!";
                }
            }
        }
        ?>

        <?php if (!empty($salah)) { ?>
            <p class="text-red-500 text-center mt-2"><?php echo $salah; ?></p>
        <?php } ?>
        </form>
         </div>
    </div>
    </div>

    <script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
</body>

</html>