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
    <div class="flex items-center justify-center min-h-screen text-center pt-20 mb-8">
        <div
            class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md w-full max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between p-4 m-2">
                <h2 class="mt-2">Kelola Antrian</h2>
                <a href="dashboard-cus.php"
                    class="mx-2 p-2 bg-green-500 hover: bg-green-400 text-white rounded-md shadow-xl">Kembali</a>
            </div>
            <!-- Main Content -->
            <!-- Wrapper -->
            <div class="flex items-start p-4 border-2 justify-start w-full">

                <!-- Table Booking -->
                <div class="flex flex-col items-start w-full p-4">
                    <table class="table-auto w-full border-collapse border border-gray-300 rounded-md text-center">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-1 py-1 text-center">waktu</th>
                                <th class="border px-4 py-2 text-center">Plat</th>
                                <th class="border px-4 py-2 text-center">Nama Customer</th>
                                <th class="border px-4 py-2 text-center">Status</th>
                                <th class="border px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query1 = mysqli_query($conn, "SELECT * FROM antrian_service a
                            JOIN kendaraan b ON a.no_police = b.no_police
                            LEFT JOIN mekanik c ON a.id_mekanik = c.id_mekanik
                            left JOIN customers d ON b.id_customer = d.id_customer
                            WHERE a.status_service = 'pending' ORDER BY a.waktu_service ASC limit 10 ");


                            while ($data_in = mysqli_fetch_array($query1)) {
                                ?>
                                <tr>
                                    <td class="border px-4 py-2 text-center"><?php echo $data_in['waktu_service'] ?></td>
                                    <td class="border px-4 py-2 text-center"><?php echo $data_in['no_police'] ?></td>
                                    <td class="border px-4 py-2 text-center"><?php echo $data_in['nama_customer'] ?></td>
                                    <td class="border px-4 py-2 text-center"><?php echo $data_in['status_service'] ?></td>
                                    <td class="border px-4 py-2 text-center">
                                        <button type="button" class="bg-gray-500 p-2 m-2 text-white prosesBtn"
                                            data-urut="<?php echo $data_in['id_urut'] ?>"
                                            data-plat="<?php echo $data_in['no_police'] ?>"
                                            data-nama="<?php echo $data_in['nama_customer'] ?>"
                                            data-kendala="<?php echo $data_in['deskripsi_masalah'] ?>"
                                            data-status="<?php echo $data_in['status_service'] ?>">
                                            Proses
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Form Booking -->
                <form action="" method="post">
                    <div
                        class="flex flex-col mx-4 border-2 border-black border-y-0 border-r-0 px-4 justify-start w-full">
                        <label class="m-2 text-start w-full">Plat Nomor</label>
                        <input type="hidden" id="formID" name="ID_URUT" readonly>
                        <input type="text" id="formPlat" name="plat_nomor"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

                        <label class="m-2 text-start w-full">Nama</label>
                        <input type="text" id="formNama" name="nama"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

                        <label class="m-2 text-start w-full">Kendala</label>
                        <textarea id="formKendala" name="kendala"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full h-24 p-2 resize-none"
                            readonly></textarea>

                        <label class="m-2 text-start w-full">Mekanik</label>
                        <select name="mekanik" id="formmekanik"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2">
                            <option value="">--Pilih--</option>
                            <?php
                            $query_mek = mysqli_query($conn, "SELECT a.* FROM mekanik a LEFT JOIN antrian_service b ON a.id_mekanik = b.id_mekanik WHERE a.status_hadir='aktif' AND b.id_mekanik IS NULL");
                            while ($data_mek = mysqli_fetch_array($query_mek)) {
                                ?>
                                <option value="<?php echo $data_mek['id_mekanik']; ?>">
                                    <?php echo $data_mek['nama']; ?>
                                </option>
                            <?php } ?>
                        </select>



                        <label class="m-2 text-start w-full">Status Service</label>
                        <input type="text" id="formstatus" name="status_ser"
                            class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

                        <div class="flex justify-between items-center w-full mt-4">
                            <button type="submit" name="proses"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 mt-2 mx-2 rounded self-center">Service
                            </button>
                            <button type="submit" name="waiting"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 mt-2 mx-2 rounded self-center">
                                Waiting
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Riwayat Service -->
            <div class="flex flex-col ">

                <div class="flex justify-between ">
                    <!-- Tabel 1 -->
                    <div class="w-1/2 border-2 border-black border-y-0 border-l-0 p-4">
                        <div class="flex justify-between mx-5 mb-4">
                            <h2>Antrian Terlewat</h2>
                        </div>
                        <table class="table-auto w-full border-collapse border border-gray-300 rounded-md">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border px-4 py-1">No Antrian</th>
                                    <th class="border px-4 py-2">Plat</th>
                                    <th class="border px-4 py-2">Status</th>
                                    <th class="border px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <?php
                            $query_tahan = mysqli_query($conn, "SELECT * FROM antrian_service a
                            JOIN kendaraan b ON a.no_police = b.no_police
                            LEFT JOIN mekanik c ON a.id_mekanik = c.id_mekanik
                            left JOIN customers d ON b.id_customer = d.id_customer
                            WHERE a.status_service = 'waiting'  limit 10");
                            while ($row = mysqli_fetch_array($query_tahan)) {
                                ?>
                                <tbody>
                                    <tr>
                                        <td class="border pl-4 py-2"><?php echo $row['id_urut']; ?></td>
                                        <td class="border px-4 py-2"><?php echo $row['no_police']; ?></td>
                                        <td class="border px-4 py-2"><?php echo $row['deskripsi_masalah']; ?></td>
                                        <td class="border px-4 py-2"><?php echo $row['status_service']; ?></td>
                                        <td class="border px-4 py-2">
                                            <button type="button" class="bg-gray-500 p-2 m-2 text-white prosesBtn"
                                                data-urut="<?php echo $data_in['id_urut'] ?>"
                                                data-plat="<?php echo $data_in['no_police'] ?>"
                                                data-nama="<?php echo $data_in['nama_customer'] ?>"
                                                data-kendala="<?php echo $data_in['deskripsi_masalah'] ?>"
                                                data-status="<?php echo $data_in['status_service'] ?>">
                                                Proses
                                            </button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Tabel 2 -->
                    <div class="w-1/2 border-2 border-r-0 border-y-0 border-black p-4">
                        <div class="flex justify-between mx-5 mb-4">
                            <h2>Antrian Proses</h2>
                        </div>
                        <table class="table-auto w-full border-collapse border border-gray-300 rounded-md">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border px-4 py-1">No Antrian</th>
                                    <th class="border px-4 py-2">Plat</th>
                                    <th class="border px-4 py-2">Status</th>
                                    <th class="border px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query_proses = mysqli_query($conn, "SELECT * FROM antrian_service a
                                    JOIN kendaraan b ON a.no_police = b.no_police 
                                    JOIN customers c ON b.id_customer = c.id_customer
                                    WHERE a.status_service = 'processed' OR a.status_service = 'waiting-payment' 
                                    LIMIT 10");

                                while ($row = mysqli_fetch_array($query_proses)) {
                                    $id_modal = $row['id_urut']; // atau bisa pakai id_service / index loop
                                    ?>
                                    <tr>
                                        <td class="border px-4 py-2"><?php echo $row['id_urut']; ?></td>
                                        <td class="border px-4 py-2"><?php echo $row['no_police']; ?></td>
                                        <td class="border px-4 py-2"><?php echo $row['status_service']; ?></td>
                                        <td class="border px-4 py-2">
                                            <?php if ($row['status_service'] == 'processed') { ?>
                                                <button type="button"
                                                    onclick="showModal('ModalStatus_<?php echo $id_modal; ?>')"
                                                    class="bg-gray-500 p-2 m-2 text-white prosesBtn">
                                                    finish
                                                </button>
                                            <?php } elseif ($row['status_service'] == 'waiting-payment') { ?>
                                                <button type="button"
                                                    onclick="showModal('ModalPembayaran_<?php echo $id_modal; ?>')"
                                                    class="bg-gray-500 p-2 m-2 text-white prosesBtn">
                                                    finish payment
                                                </button>
                                            <?php } ?>
                                        </td>
                                    </tr>

                                    <?php
                                    // Kirim ID modal sebagai parameter
                                    include("kelola-status.php");        // ModalStatus_<?php echo $id_modal; ?
                                    include("kelola-Pembayaran.php");    // ModalPembayaran_<?php echo $id_modal; ?>
                                
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Ambil semua tombol dengan class .prosesBtn
        const prosesButtons = document.querySelectorAll('.prosesBtn');

        // Form field
        const inputNama = document.getElementById('formNama');
        const inputPlat = document.getElementById('formPlat');
        const inputKendala = document.getElementById('formKendala');
        const inputstatus = document.getElementById('formstatus');
        const inputID = document.getElementById('formID');


        // Tambahkan event click ke setiap tombol
        prosesButtons.forEach(button => {
            button.addEventListener('click', () => {
                const nama = button.getAttribute('data-nama');
                const plat = button.getAttribute('data-plat');
                const kendala = button.getAttribute('data-kendala');
                const status = button.getAttribute('data-status');
                const urut = button.getAttribute('data-urut');

                inputNama.value = nama;
                inputPlat.value = plat;
                inputKendala.value = kendala;
                inputstatus.value = status;
                inputID.value = urut;
            });
        });
    </script>
    <!-- Tombol Buka Sidebar (floating button) -->
    <!-- Tambahkan di sini jika diperlukan -->

    <?php
    if (isset($_POST['proses'])) {
        include '../koneksi.php';
        $status = $_POST['status_ser'];
        $plat_nomor = $_POST['plat_nomor'];
        $id_mekanik = $_POST['mekanik'];
        $id_urut = $_POST['ID_URUT'];
        $email = $_GET['email'];

        $query = ("UPDATE antrian_service SET status_service='processed', id_mekanik='$id_mekanik' WHERE id_urut='$id_urut'");
        $result = mysqli_query($conn, $query);
        echo "<script>window.location.href = 'kelola-antrian.php?email=$email';</script>";
    }


    if (isset($_POST['waiting'])) {
        include '../koneksi.php';
        $plat_nomor = $_POST['plat_nomor'];
        $id_urut = $_POST['ID_URUT'];
        $email = $_GET['email'];

        $query = ("UPDATE antrian_service SET status_service='waiting' WHERE id_urut='$id_urut'");
        mysqli_query($conn, $query);
        echo "<script>window.location.href = 'kelola-antrian.php?email=$email';</script>";
    }
    ?>


</body>

</html>
<script>
    document.addEventListener('click', function (e) {
        ['Modal1', 'Modal2'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal && modal.contains(e.target) && e.target === modal) {
                closeModal(id);
            }
        });
    });
</script>
<script>
    function showModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>