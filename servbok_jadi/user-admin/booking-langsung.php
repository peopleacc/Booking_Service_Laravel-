<?php
include '../koneksi.php';

$email = isset($_GET['email']) ? $_GET['email'] : '';
$data_cus = ['email' => $email]; // Dummy, ganti dengan query jika perlu

if (isset($_POST['proses'])) {
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_pem']);
    $kendala = mysqli_real_escape_string($conn, $_POST['kendala']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    // Cek apakah kendaraan sudah ada
    $cek_kendaraan = mysqli_query($conn, "SELECT * FROM kendaraan WHERE no_police='$plat_nomor'");
    if (mysqli_num_rows($cek_kendaraan) == 0) {
        // Insert kendaraan baru, id_customer diset 3 (sebaiknya dinamis)
        mysqli_query($conn, "INSERT INTO kendaraan VALUES('$plat_nomor','$nama','$jenis',2)");
    }
   
    


    // Ambil urutan antrian terbaru
    $urut = mysqli_query($conn, "SELECT max(id_urut) as max_urut FROM antrian_service");
    $row = mysqli_fetch_assoc($urut);
    $index = ($row['max_urut'] ?? 0) + 1;

    // Insert ke antrian_service
    mysqli_query($conn, "INSERT INTO antrian_service(id_urut,no_police,waktu_service,deskripsi_masalah,status_service) VALUES ($index,'$plat_nomor',CURRENT_TIMESTAMP,'$kendala','pending')");

    echo "<script>window.location.href = 'kelola-antrian.php?email=$email';</script>";
    exit;
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Langsung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/indexstyle2.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include("sidebar.php"); ?>
    <div class="flex items-center justify-center min-h-screen text-center pt-20 mb-8">
        <div class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md w-full max-w-2xl mx-auto">
            <div class="flex justify-between p-4 m-2">
                <h2 class="mt-2">Booking Langsung</h2>
                <a href="dashboard-cus.php?email=<?php echo htmlspecialchars($data_cus['email']); ?>"
                    class="mx-2 p-2 bg-green-500 rounded-md shadow-xl">Kembali</a>
            </div>
            <div class="flex items-start p-4 border-2 justify-start w-full">
                <div class="flex flex-col items-start w-full p-4 ">
                    <form action="" method="post" class="flex flex-col items-start w-full">
                        <label for="" class="m-2 self-start">Plat Nomor</label>
                        <input type="text" name="plat_nomor"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                            placeholder="no police" required>
                        <label for="" class="m-2 self-start">Nama Kendaraan</label>
                        <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                            placeholder="Nama Kendaraan" name="nama" required>
                        <label class="m-2 w-full text-left block">Jenis Pembayaran</label>
                        <select name="jenis_pem" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2">
                            <option value="mobil"> mobil </option>
                            <option value="motor"> motor </option>
                        </select>
                        <label for="" class="m-2 self-start">Kendala</label>
                        <textarea
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full h-44 p-2 pt-2 resize-none"
                            placeholder="Tulis kendala Anda di sini..." name="kendala" required></textarea>
                        <button type="submit" name="proses"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 mt-2 rounded">Booking
                            Service</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
