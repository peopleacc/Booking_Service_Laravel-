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

    <?php include("sidebar.php"); ?>

    <!-- Login Section -->
    <div class="flex items-center justify-center min-h-screen text-center pt-20">
        <div class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md w-auto">
            <div class="flex jusify-beetwen mx-5 my-4  ">
                <h2>Riwayat Service Anda</h2>
            </div>
            <div class="">
                <div class="flex jusify-between mx-8 mt-4">

                </div>
                <div class="flex items-center p-4 border-2 w-full">
                    <div class="flex flex-col items-start w-full">
                        <table class="table-auto w-full border-collapse border border-gray-300 rounded-md">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border px-4 py-2">Tanggal</th>
                                    <th class="border px-4 py-2">Nama Customer</th>
                                    <th class="border px-4 py-2">Plat</th>
                                    <th class="border px-4 py-2">Kendala</th>
                                    <th class="border px-4 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query1 = mysqli_query($conn, "SELECT * FROM antrian_service a JOIN kendaraan b ON a.no_police = b.no_police");
                                while ($data_in = mysqli_fetch_array($query1)) {
                                    ?>
                                    <tr>
                                        <td class="border px-4 py-2"><?php echo $data_in['id_urut'] ?></td>
                                        <td class="border px-4 py-2"><?php echo $data_in['waktu_service'] ?></td>
                                        <td class="border px-4 py-2"><?php echo $data_in['no_police'] ?></td>
                                        <td class="border px-4 py-2"><?php echo $data_in['deskripsi_masalah'] ?></td>
                                        <td class="border px-4 py-2"><?php echo $data_in['status_service'] ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Buka Sidebar (floating button) -->

</body>


</html>