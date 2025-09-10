<?php
include "header.php";
include "connection.php";

$sql = "SELECT * FROM product";
$result = $conn->query($sql);

if(isset($_POST['update_btn'])){
  $update_id = $_POST['update_id'];
  $name = $_POST['update_name'];
  $des = $_POST['update_des'];
  $unit = $_POST['update_unit'];
  $unitprice = $_POST['update_unitprice'];
  
  $update_query = mysqli_query($conn, "UPDATE `product` SET unitprice = '$unitprice', name='$name', des='$des', unit='$unit' WHERE id = '$update_id'");
  if($update_query){
     header('location:index.php');
  };
}

if(isset($_GET['remove'])){
  $remove_id = $_GET['remove'];
  mysqli_query($conn, "DELETE FROM `product` WHERE id = '$remove_id'");
  header('location:index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Status Sewa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .table-container {
      background: #ffffff;
      border-radius: 20px;
      padding: 25px;
      margin-top: 40px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    h3 {
      font-weight: 600;
      color: #1e293b;
    }
    thead {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      color: #1e293b;
      font-weight: 600;
    }
    .table tbody tr:hover {
      background-color: #f1f5f9;
      transition: 0.2s;
    }
    .btn-danger {
      background-color: #ef4444;
      border: none;
      border-radius: 10px;
      font-weight: 500;
      padding: 6px 12px;
    }
    .btn-danger:hover {
      background-color: #dc2626;
    }
    .badge-price {
      font-size: 0.9rem;
      padding: 0.5em 0.75em;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="table-container">
      <h3 class="mb-4 text-center"><i class="bi bi-people-fill me-2"></i>Status Sewa</h3>
      <div class="table-responsive">
        <table class="table table-hover table-striped align-middle text-center">
          <thead>
            <tr>
              <th>Nama Penyewa</th>
              <th>Jenis Kamar</th>
              <th>No Kamar</th>
              <th>Durasi</th>
              <th>Harga Sewa</th>
              <th>Tgl Masuk</th>
              <th>Tgl Keluar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php
          if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
          ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
              <tr>
                <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['des']; ?></td>
                <td><?php echo $row['no_kamar']; ?></td>
                <td><?php echo $row['unit']; ?> Bulan</td>
                <td><span class="badge bg-success badge-price">Rp <?php echo number_format($row['unitprice'], 0, ',', '.'); ?></span></td>
                <td><?php echo $row['tanggal_masuk']; ?></td>
                <td><?php echo $row['tanggal_keluar']; ?></td>
                <td>
                  <a class="btn btn-danger" href="index.php?remove=<?php echo $row['id']; ?>" onclick="return confirm('Yakin mau hapus penyewa ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            </form>
          <?php 
            }
          } else {
            echo '<tr><td colspan="7" class="text-muted">Tidak ada data penyewa</td></tr>';
          }
          ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>