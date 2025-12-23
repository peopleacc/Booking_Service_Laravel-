<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/indexstyle2.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
</head>

<body>
    <!-- Navbar -->
    <?php include("sidebar.php"); ?>

    <!-- Login Section -->
    <div class="flex items-center justify-center min-h-screen text-center pt-20">
        <div class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md w-auto">
            <div class="flex justify-between p-4 m-2">
                <h2>Tambah kendaraan</h2>
                 <a href="dashboard-cus.php?email=<?php echo $data_cus['email'] ?>"
                    class="mx-2 p-2 bg-green-500 rounded-md shadow-xl">Kembali</a>
            </div>
            <form action="" method="post">
            <div class="flex items-center p-4 border-2 w-">
                <div class="flex flex-col items-start w-full p-4 border-2 border-black border-y-0 border-l-0">
                    <label for="" class="m-2" > Plat Nomor </label>
                    <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                        name="plat" >
                    <label for="" class="m-2" > Nama Kendaraan </label>
                    <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                         name="nama" >
                    <label for=""class="m-2"> Jenis Kendaraan </label>
                     <select name="jenis"  class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2">
                        <option value="">--Pilih--</option>
                        <option value="mobil" > Mobil </option>
                        <option value="motor" > Motor </option>
                    </select>
                </div>
                <div class="flex flex-col item-start justify-start">
                    <button class="bg-blue-500 rounded-md shadow-xl m-12" name="proses">
                        <h2 class="p-4"> tambah</h2>
                    </button>
                </div>
            </div>
            </form>    
            <div class="flex flex-col my-8 m-2">
                <div class="flex jusify-beetwen mx-5 mb-4  ">
                    <h2>Pilih Kendaraan Anda </h2>
                </div>
                <div class="">
                    <div class="flex jusify-between mx-8 mt-4">
                        <table class="table-auto w-full border-collapse border border-gray-300 rounded-md">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border px-4 py-1">Jenis Kendaraan</th>
                                    <th class="border px-4 py-2">Plat</th>
                                    <th class="border px-4 py-2">Nama Kendaraan</th>
                                    <th class="border px-4 py-2">aksi</th>
                                </tr>
                            </thead>


                            <tbody>
                                <?php
                                $email = $_GET['email'];
                                $query_list = mysqli_query($conn, "SELECT * FROM kendaraan a JOIN kendaraan b ON a.no_police = b.no_police join customers c on b.id_customer=c.id_customer WHERE c.email = '$email'");
                                while ($data_kta = mysqli_fetch_array($query_list)) {
                                    ?>
                                    ` <tr class="items-center">
                                        <td class="flex items-center border px-4 py-2 text-start">
                                            <?php if($data_kta['jenis_kendaraan'] == 'motor'){ ?>
                                                <img src="../asset/motor.jpg" class="w-8 h-8 ml-2 rounded-full" alt="Motor Image">
                                                <span class="ml-3">Motor</span>
                                            <?php } else if($data_kta['jenis_kendaraan'] == 'mobil') { ?>
                                                <img src="../asset/profilken.jpg" class="w-8 h-8 ml-2 rounded-full" alt="Mobil Image">
                                                <span class="ml-3">Mobil</span>
                                            <?php } ?>
                                        </td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['no_police'] ?></td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['nama_kendaraan'] ?></td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <a  href="informasi-ken.php?email=<?php echo $email ?>&&no_police=<?php echo $data_kta['no_police'] ?>"
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                                Pilih
                                            </a>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
            </div>

        </div>
        
    </div>
     <?php
if (isset($_POST['proses'])) {
    include '../koneksi.php';
    $plat_nomor = mysqli_real_escape_string($conn, $_POST['plat']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $id_customer = $data_cus['id_customer']; // ambil email dari session atau data customer
    $email = isset($_GET['email']) ? $_GET['email'] : ''; // pastikan email ada

    $query = "INSERT INTO kendaraan VALUES('$plat_nomor','$nama','$jenis','$id_customer')";
    mysqli_query($conn, $query);
    echo "<script>window.location.href = 'tambahkendaraan.php?email=$email';</script>";
}
?>
    


</body>

</html>