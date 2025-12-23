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
            <div class="flex justify-start p-4 m-2">
                <h2 class="text-2xl font-bold">Informasi Kendaraan</h2>
            </div>
            <div class="flex items-center p-4 border-2">

                <div class="flex flex-col items-center w-full p-4 border-2 border-black border-y-0 border-l-0">
                    <a class="bg-green-500 rounded-md shadow-xl m-12 text-white text-center"
                        href="tambahkendaraan.php?email=<?php echo $data_cus['email'] ?>">
                        <h2 class="p-4">Pilih kendaraan</h2>
                    </a>
                    <?php
                    if (isset($_GET['email']) && isset($_GET['no_police'])) {
                        $email = $_GET['email'];
                        $no_police = $_GET['no_police'];
                        // Perbaiki nama tabel dan join
                        $query3 = mysqli_query($conn, "SELECT * FROM kendaraan a 
                        JOIN customers b ON a.id_customer = b.id_customer 
                        LEFT JOIN antrian_service c ON a.no_police = c.no_police 
                        WHERE b.email='$email' AND a.no_police='$no_police' limit 1");      
                        while ($data_kendaraan = mysqli_fetch_array($query3)) { ?>

                            <label for="" class="m-2">Plat Nomor</label>
                            <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                                value="<?php echo $no_police; ?>" readonly>
                            <label for="" class="m-2">Nomor Telpon</label>
                            <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                                value="<?php echo $data_kendaraan['no_telepon']; ?>" readonly>
                            <label for="" class="m-2">Status Booking</label>
                            <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" value="<?php 
                                $status = $data_kendaraan['status_service'];
                                    if ($status == 'pending') {
                                        echo 'Pending';
                                    } elseif ($status == 'processed') {
                                        echo 'Diproses';
                                    } elseif ($status == 'waiting') {
                                        echo 'Menunggu';
                                    } elseif ($status == 'finish') {
                                        echo 'Selesai';
                                    } else {
                                        echo 'Tidak Diketahui';
                                    }
                                    ?>" 
                                readonly>
                        </div>
                        <div class="flex flex-col items-start justify-start">
                            <a class="bg-blue-500 rounded-md shadow-xl m-12 text-white"
                                href="booking.php?email=<?php echo $data_cus['email']; ?>&&no_police=<?php echo $no_police ?>">
                                <h2 class="p-4">Booking</h2>
                            </a>
                        </div>
                    <?php }
                    } else { ?>
                    <div class="bg-yellow-300 p-5 text-black text-center rounded">
                        <p>Anda belum menginput kendaraan</p>
                    </div>
                <?php } ?>
            </div>


        </div>
    </div>
    </div>
</body>

</html>