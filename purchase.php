<?php
include "header.php";
include "connection.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $des = $_POST['des'];
    $unit = $_POST['unit'];
    $unitprice = $_POST['unitprice'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $no_kamar = $_POST['no_kamar'];
    
    $tanggal_keluar = date('Y-m-d', strtotime("+$unit months", strtotime($tanggal_masuk)));

    // Query insert ke tabel product
    $insertsql_product = "INSERT INTO product(name, des, unit, unitprice, tanggal_masuk, tanggal_keluar, no_kamar) 
                          VALUES ('$name', '$des', '$unit', '$unitprice', '$tanggal_masuk', '$tanggal_keluar', '$no_kamar')";

    // Query insert ke tabel purchase
    $insertsql_purchase = "INSERT INTO purchase(name, des, unit, unitprice, tanggal_masuk, tanggal_keluar, no_kamar) 
                           VALUES ('$name', '$des', '$unit', '$unitprice', '$tanggal_masuk', '$tanggal_keluar', '$no_kamar')";

    // Eksekusi query purchase
    if ($conn->query($insertsql_purchase) === TRUE) {
        // Data purchase berhasil disimpan
    } else {
        echo "Error: " . $insertsql_purchase . "<br>" . $conn->error;
    }

    // Eksekusi query product
    if ($conn->query($insertsql_product) === TRUE) {
        echo "<div class='alert alert-success'>✅ Data Penyewa Berhasil Disimpan</div>";
    } else {
        echo "Error: " . $insertsql_product . "<br>" . $conn->error;
    }
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }
        h5 {
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            border: none;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="form-card">
        <h5><i class="bi bi-people"></i> Tambah Penyewa</h5>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <div class="mb-3">
                <label for="exampleInputName" class="form-label">Nama Penyewa</label>
                <input type="text" name="name" class="form-control" id="exampleInputName" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputDes" class="form-label">Jenis Kamar</label>
                 <select name="des" class="form-control" id="exampleInputDes" required>
                    <option value="">-- Pilih Jenis Kamar --</option>
                    <option value="Basic">Kamar Basic</option>
                    <option value="Exclusive">Kamar Exclusive</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnit" class="form-label">Durasi Sewa (Bulan)</label>
                <input type="number" name="unit" class="form-control" id="exampleInputUnit" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnitprice" class="form-label">No Kamar</label>
                <input type="text" name="no_kamar" class="form-control" id="exampleInputUnitprice" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnitprice" class="form-label">Harga Kamar</label>
                <input type="number" name="unitprice" class="form-control" id="exampleInputUnitprice" required>
            </div>
            <div class="mb-3">
                <label for="exampleInputUnitprice" class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" id="exampleInputDateIn" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="submit">Simpan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>