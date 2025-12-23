<!-- Modal Konfirmasi -->
<div id="ModalPembayaran_<?php echo $row['id_urut']; ?>"
  class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-[9999]">
  <div class="bg-white p-6 rounded shadow-xl w-1/3">
    <h2 class="text-xl font-bold mb-4">Kelola Pembayaran</h2>

    <form method="POST" class="flex flex-col items-start justify-start w-full">
      <input type="hidden" name="ID_URUT" value="<?php echo htmlspecialchars($row['id_urut']); ?>" readonly>

      <label class="m-2 w-full text-left block">No Police</label>
      <input type="text" name="plat_nomor" value="<?php echo htmlspecialchars($row['no_police']); ?>"
        class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

      <label class="m-2 w-full text-left block">Nama</label>
      <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama_customer']); ?>"
        class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

      <label class="m-2 w-full text-left block">Kendala</label>
      <textarea name="kendala" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full h-24 p-2 resize-none"
        readonly><?php echo htmlspecialchars($row['deskripsi_masalah']); ?></textarea>

      <label class="m-2 w-full text-left block">Jenis Pembayaran</label>
      <select name="jenis_pem" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2">
        <option value="Cash"> Cash </option>
        <option value="QRIS"> QRIS </option>
      </select>

      <div class="my-4 w-full bg-stone-100 p-3 rounded-lg shadow-lg ">
        <p class="mb-4 text-left">Total service:</p>
        <?php
        $queryJUM = mysqli_query($conn, "SELECT sum(harga) as total FROM detail a 
        JOIN service b ON a.id_service = b.id_service 
        JOIN antrian_service c ON a.id_urut = c.id_urut 
        WHERE c.id_urut = '" . $row['id_urut'] . "'");
        $datasemua = mysqli_fetch_array($queryJUM);
        $Tot = $datasemua["total"];
        $cust = $row["id_customer"];
        $querytotal = mysqli_query(
          $conn,
          "SELECT * FROM detail a 
        JOIN service b ON a.id_service = b.id_service 
        JOIN antrian_service c ON a.id_urut = c.id_urut 
        WHERE c.id_urut = '" . $row['id_urut'] . "'"
        );
        while ($datatotal = mysqli_fetch_array($querytotal)) { ?>
          <div class="flex flex-col m-2">
            <div class="flex ">

              <?php echo $datatotal["jenis_service"] ?> - <?php echo $datatotal["harga"]; ?>
            </div>
          </div>
        <?php } ?>
        <div class="">
          <p>Total = <?php echo $Tot; ?>
          </p>
        </div>

      </div>

      <div class="flex justify-end gap-2 w-full">
        <button type="button" onclick="closeModal('ModalPembayaran_<?php echo $row['id_urut']; ?>')"
          class="bg-gray-400 px-4 py-2 text-white rounded">Batal</button>
        <button type="submit" name="submit_hapus" class="bg-green-600 px-4 py-2 text-white rounded">Sekesaikan
          Pembayaran</button>
      </div>
    </form>
  </div>
</div>

<?php
if (isset($_POST['submit_hapus'])) {
  include '../koneksi.php';

  $id_urut = mysqli_real_escape_string($conn, $_POST['ID_URUT']);
  $email = isset($_GET['email']) ? mysqli_real_escape_string($conn, $_GET['email']) : '';
  $jenis_pem = mysqli_real_escape_string($conn, $_POST['jenis_pem']);

  // Update status_service dan jenis_pembayaran
  $update = mysqli_query($conn, "UPDATE antrian_service SET status_service='finish', jenis_pembayaran='$jenis_pem', tanggal_selesai=NOW() WHERE id_urut='$id_urut'");

  if ($update) {
    echo "<script>window.location.href = 'cetak.php?email=$email&&id_urut=$id_urut';</script>";
  } else {
    echo "<div class='text-red-500'>Gagal update status: " . mysqli_error($conn) . "</div>";
  }
}
?>
<script>
  function showModal(id) {
    document.getElementById(id).classList.remove('hidden');
  }
  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
  }
</script>