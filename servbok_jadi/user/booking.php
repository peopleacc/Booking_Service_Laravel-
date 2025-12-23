<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/indexstyle2.css">
</head>

<body>
    <!-- Navbar -->
    <?php include("sidebar.php"); ?>

    <!-- Login Section -->
    <div class="flex items-center justify-center min-h-screen text-center pt-20 mb-8">
        <div
            class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md w-full max-w-5xl mx-auto">
            <div class="flex justify-between p-4 m-2">
                <h2 class="mt-2">Booking kendaraan</h2>
                <a href="dashboard-cus.php?email=<?php echo $data_cus['email'] ?>"
                    class="mx-2 p-2 bg-green-500 rounded-md shadow-xl">Kembali</a>
            </div>

            <div class="flex items-start p-4 border-2 justify-start w-full">
                <div class="flex flex-col items-start w-1/2 p-4 border-2 border-black border-y-0 border-l-0">
                    <?php
                    $no = 1;
                    $email = $_GET['email'];
                    $plat = $_GET['no_police'];
                    $query_ken = mysqli_query($conn, "SELECT * FROM kendaraan a JOIN customers b ON a.id_customer = b.id_customer WHERE b.email = '" . $_GET['email'] . "' and a.no_police='$plat'");
                    while ($data_ken = mysqli_fetch_array($query_ken)) {
                        ?>
                        <form action="" method="post" class="flex flex-col items-start w-full">
                            <label for="" class="m-2 self-start">Plat Nomor</label>
                            <input type="text" name="plat_nomor"
                                class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                                value="<?php echo $data_ken['no_police'] ?>" readonly>
                            <label for="" class="m-2 self-start">Jenis Kendaraan</label>
                            <input type="text" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2"
                                value="<?php echo $data_ken['jenis_kendaraan'] ?>" name="jenis-kendaraan" readonly>
                            <label for="" class="m-2 self-start">Kendala</label>
                            <textarea
                                class="border-2 border-blue-500 bg-gray-100 rounded-md w-full h-44 p-2 pt-2 resize-none"
                                placeholder="Tulis kendala Anda di sini..." name="kendala"></textarea>
                            <button type="submit" name="proses"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 mt-2 rounded">Booking
                                Service</button>
                        </form>
                    <?php } ?>
                </div>
                <div class="flex flex-col">
                    <?php
                    $query_peg = mysqli_query($conn, "SELECT count(*) as total FROM mekanik WHERE status_hadir = 'aktif'");
                    while ($data_peg = mysqli_fetch_array($query_peg)) {
                        ?>
                        <div class="flex jusify-beetwen mx-5">
                            <img src="../asset/icon-removebg-preview.png" class="w-12" alt="">
                            <h2>pegawai 5/<?php echo $data_peg['total'] ?></h2>
                        </div>
                    <?php } ?>
                    <!-- Nomor Antrian Saat Ini -->
                    <div class="flex justify-between mx-8 mt-4">
                        <div>
                            <h2>Nomor Antrian Saat Ini: </h2>
                        </div>
                        <?php
                        $query_peg2 = mysqli_query($conn, "SELECT id_urut FROM antrian_service a JOIN mekanik b on a.id_mekanik=b.id_mekanik where status_service = 'processed'");
                        while ($data_peg2 = mysqli_fetch_array($query_peg2)) { ?>
                            <div class="flex items-center ml-4">
                                <div class="bg-green-500 rounded-full flex items-center justify-center"
                                    style="width:56px; height:56px;">
                                    <span class="text-black text-lg font-bold"><?php echo $data_peg2['id_urut'] ?></span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <?php
                    $query_kta = mysqli_query($conn, "
                                SELECT * FROM antrian_service a
                                JOIN kendaraan b ON a.no_police = b.no_police
                                JOIN customers c ON b.id_customer = c.id_customer
                                WHERE c.email = '$email'
                                AND (
                                    a.status_service = 'pending'
                                    OR a.status_service = 'processed'
                                    OR a.status_service = 'waiting'
                                    OR a.status_service = 'waiting-payment'
                                )
                                ORDER BY a.waktu_service DESC
                                LIMIT 1
                            ");
                    while ($data_kta = mysqli_fetch_array($query_kta)) { ?>
                        <!-- Nomor Anda -->
                        <div class="flex justify-start mx-8 mt-10">
                            <div>
                                <h2>Nomor Anda: </h2>
                            </div>
                            <div class="flex items-start ml-4">
                                <div class="bg-yellow-500 rounded-full flex items-center justify-center"
                                    style="width:56px; height:56px;">
                                    <span class="text-black text-lg font-bold"><?php echo $data_kta['id_urut']; ?></span>
                                </div>
                            </div>
                        </div>


                        <div class="flex jusify-between mx-8 mt-10 ">
                            <div>
                                <h2>Status Anda: </h2>
                            </div>
                            <div class="items-center justify-center rounded-full ml-4">
                                <h2 class="bg-gray-500 text-white p-2 rounded-md"><?php echo $data_kta['status_service']; ?>
                                    <?php if ($data_kta['status_service'] == 'waiting-payment') { ?>
                                        <div class="my-4 w-full bg-stone-100 p-4 rounded-lg shadow-lg">
                                            <p class="mb-4 text-left font-semibold text-black">Total Service:</p>

                                            <?php
                                            $id_urut = $data_kta['id_urut'];

                                            $querytotal = mysqli_query($conn, "
                        SELECT * FROM detail a 
                        JOIN service b ON a.id_service = b.id_service 
                        JOIN antrian_service c ON a.id_urut = c.id_urut 
                        WHERE c.id_urut = '$id_urut'
                    ");

                                            $jumlah_total = 0;
                                            while ($datatotal = mysqli_fetch_array($querytotal)) {
                                                $jumlah_total += $datatotal['harga']; ?>
                                                <div class="flex justify-between border-b py-1 text-black">
                                                    <span><?php echo $datatotal['jenis_service']; ?></span>
                                                    <span>Rp <?php echo number_format($datatotal['harga'], 0, ',', '.'); ?></span>
                                                </div>
                                            <?php } ?>

                                            <div class="flex justify-between mt-4 font-bold border-t pt-2 text-black">
                                                <span>Total</span>
                                                <span>Rp <?php echo number_format($jumlah_total, 0, ',', '.'); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>



                                </h2>
                            </div>
                        </div>

                        <div class="flex jusify-between mx-8 mt-10 ">
                            <div>
                                <h2>Waktu service: </h2>
                            </div>
                            <div class="items-center justify-center rounded-full ml-4">
                                <h2 class="bg-gray-500 text-white p-2 rounded-md"><?php echo $data_kta['waktu_service'] ?>
                                </h2>
                            </div>
                        </div>

                    </div>

                </div>
            <?php } ?>
            <div class="flex flex-col my-8 m-2">
                <div class="flex jusify-beetwen mx-5 mb-4  ">
                    <h2>Riwayat Service Anda</h2>
                </div>
                <div class="">
                    <div class="flex jusify-between mx-8 mt-4">
                        <table class="table-auto w-full border-collapse border border-gray-300 rounded-md">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border px-4 py-1">Tanggal</th>
                                    <th class="border px-4 py-2">Plat</th>
                                    <th class="border px-4 py-2">Kendala</th>
                                    <th class="border px-4 py-2">Status</th>
                                    <th class="border px-4 py-2">Aksi</th>
                                </tr>
                            </thead>


                            <tbody>
                                <?php
                                $query_list = mysqli_query($conn, "SELECT * FROM antrian_service a JOIN kendaraan b ON a.no_police = b.no_police join customers c on b.id_customer=c.id_customer WHERE c.email = '" . $_GET['email'] . "' limit 5");
                                while ($data_kta = mysqli_fetch_array($query_list)) {
                                    ?>
                                    <tr class="items-center">
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['waktu_service'] ?>
                                        </td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['no_police'] ?>
                                        </td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['deskripsi_masalah'] ?>
                                        </td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php echo $data_kta['status_service'] ?>
                                        </td>
                                        <td class="border px-4 py-2 items-center text-center">
                                            <?php if ($data_kta['status_service'] == 'pending') { ?>
                                                <a class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition"
                                                    href="hapusantrian.php?id_urut=<?php echo $data_kta['id_urut']; ?>&email=<?php echo $_GET['email']; ?>&no_police=<?php echo $data_kta['no_police']; ?>"
                                                    onclick="return confirm('yakin hapus?')">
                                                    Hapus
                                                </a>

                                            <?php } elseif ($data_kta['status_service'] == 'finish') { ?>
                                                <a class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition"
                                                    href="../user-admin/cetak.php?id_urut=<?php echo $data_kta['id_urut']; ?>&email=<?php echo $_GET['email']; ?>&no_police=<?php echo $data_kta['no_police']; ?>">
                                                    cetak
                                                </a>
                                            <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['proses'])) {
        $plat_nomor = $_POST['plat_nomor'];
        $jenis_kendaraan = $_POST['jenis-kendaraan'];
        $kendala = $_POST['kendala'];
        $email = $_GET['email'];
        $no_police = $_GET['no_police'];

        $query_abismy = mysqli_query($conn, "
    SELECT status_service 
    FROM antrian_service a 
    JOIN kendaraan b ON a.no_police = b.no_police 
    JOIN customers c ON b.id_customer = c.id_customer 
    WHERE c.email = '$email' 
    AND status_service IN ('pending', 'processed', 'waiting')
    LIMIT 1
");
        if (mysqli_num_rows($query_abismy) > 0) {
            echo "<script>alert('Anda sudah melakukan booking service!');</script>";
            echo "<script>window.location.href = 'booking.php?email=$email&&no_police=$no_police';</script>";
            exit;
        }
        if (empty($kendala)) {
            echo "<script>alert('Kendala tidak boleh kosong!');</script>";
            exit;
        }

        $urut = mysqli_query($conn, "SELECT max(id_urut) as max_urut FROM antrian_service");
        $row = mysqli_fetch_assoc($urut);
        $index = ($row['max_urut'] ?? 0) + 1;

        $query = "INSERT INTO antrian_service(id_urut, no_police, waktu_service, deskripsi_masalah, status_service) 
          VALUES ($index, '$no_police', CURRENT_TIMESTAMP, '$kendala', 'pending')";
        mysqli_query($conn, $query);

        echo "<script>alert('Booking service berhasil!');</script>";
        echo "<script>window.location.href = 'booking.php?email=$email&&no_police=$no_police';</script>";
    }




    ?>
</body>

</html>