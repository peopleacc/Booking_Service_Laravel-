<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['id_urut'])) {
    $id_antrian=$_GET['id_urut'];
    $email=$_GET['email'];
    $no_police=$_GET['no_police'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM antrian_service WHERE id_urut='$id_antrian'");
 
// After delete redirect to Home, so that latest user list will be displayed.
echo "<script>
        window.location.href = 'booking.php?email=$email&&no_police=$no_police';
      </script>";
      ?>