<!-- Modal Konfirmasi -->
<div id="ModalStatus_<?php echo $row['id_urut']; ?>" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-[9999]">
  <div class="bg-white p-6 rounded shadow-xl w-1/3">
    <h2 class="text-xl font-bold mb-4">Kelola Service</h2>

    <form method="POST" class="flex flex-col items-start justify-start w-full">
      <input type="hidden" name="ID_URUT" value="<?php echo htmlspecialchars($row['id_urut']); ?>" readonly>
      <input type="hidden" name="mekanik" value="<?php echo htmlspecialchars($row['id_mekanik']); ?>">

      <label class="m-2 w-full text-left block">No Police</label>
      <input type="text" name="plat_nomor" value="<?php echo htmlspecialchars($row['no_police']); ?>"
        class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

      <label class="m-2 w-full text-left block">Nama</label>
      <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama_customer']); ?>"
        class="border-2 border-blue-500 bg-gray-100 rounded-md w-full p-2" readonly>

      <label class="m-2 w-full text-left block">Kendala</label>
      <textarea name="kendala" class="border-2 border-blue-500 bg-gray-100 rounded-md w-full h-24 p-2 resize-none"
        readonly><?php echo htmlspecialchars($row['deskripsi_masalah']); ?></textarea>

      <div class="my-4 w-full">

        <div class="space-y-3 my-4 w-full bg-stone-100 p-3 rounded-lg shadow-lg">
          <?php
          $queryserv = mysqli_query($conn, 'SELECT * FROM service');
          while ($dataserv = mysqli_fetch_array($queryserv)) { ?>
            <label class="flex items-center space-x-3">
              <input type="checkbox" name="service[]" value="<?php echo $dataserv['id_service']; ?>"
                class="form-checkbox text-blue-600 w-5 h-5">
              <span class="text-gray-700">
                <?php echo htmlspecialchars($dataserv['jenis_service']); ?> - harga: Rp
                <?php echo number_format($dataserv['harga'], 0, ',', '.'); ?>
              </span>
            </label>
          <?php } ?>
        </div>
      </div>

      <div class="flex justify-end gap-2 w-full">
        <button type="button" onclick="closeModal('ModalStatus_<?php echo $row['id_urut']; ?>')"
          class="bg-gray-400 px-4 py-2 text-white rounded">Batal</button>
        <button type="submit" name="submit_antrian" class="bg-green-600 px-4 py-2 text-white rounded">Proses
          Pembayaran</button>
      </div>
    </form>
  </div>
</div>

<?php
if (isset($_POST['submit_antrian'])) {
  include '../koneksi.php';

  $id_urut = mysqli_real_escape_string($conn, $_POST['ID_URUT']);
  $email = mysqli_real_escape_string($conn, $_GET['email']);
  $services = $_POST['service'];
  $id_mekanik = mysqli_real_escape_string($conn, $_POST['mekanik']);

  // Insert detail untuk setiap service
  foreach ($services as $id_service) {
    $id_service = mysqli_real_escape_string($conn, $id_service);
    mysqli_query($conn, "INSERT INTO detail (id_service, id_urut) VALUES ('$id_service', '$id_urut')");
  }

  // Update status dan id_mekanik hanya sekali
  mysqli_query($conn, "UPDATE antrian_service SET id_mekanik = NULL, status_service = 'waiting-payment' WHERE id_urut = '$id_urut'");

echo "<script>alert('Data berhasil diproses'); window.location.href = 'kelola-antrian.php?email=$email';</script>";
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
