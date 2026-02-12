<?php
$conn = mysqli_connect("localhost", "root", "", "kampus");

// jumlah data per halaman
$batas = 5;

// cek halaman aktif
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

// posisi awal data
$halaman_awal = ($halaman - 1) * $batas;

// hitung total data
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$jumlah_data = mysqli_num_rows($data);

// hitung total halaman
$total_halaman = ceil($jumlah_data / $batas);

// ambil data sesuai halaman
$query = mysqli_query($conn, 
    "SELECT * FROM mahasiswa 
     LIMIT $halaman_awal, $batas");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Data Mahasiswa</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = $halaman_awal + 1;
        while($row = mysqli_fetch_array($query)){
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['nim']; ?></td>
                <td><?php echo $row['prodi']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination justify-content-center">

            <?php if($halaman > 1){ ?>
            <li class="page-item">
                <a class="page-link" href="?halaman=<?php echo $halaman - 1; ?>">Previous</a>
            </li>
            <?php } ?>

            <?php for($x=1; $x<=$total_halaman; $x++){ ?>
            <li class="page-item <?php echo ($x == $halaman) ? 'active' : ''; ?>">
                <a class="page-link" href="?halaman=<?php echo $x; ?>"><?php echo $x; ?></a>
            </li>
            <?php } ?>

            <?php if($halaman < $total_halaman){ ?>
            <li class="page-item">
                <a class="page-link" href="?halaman=<?php echo $halaman + 1; ?>">Next</a>
            </li>
            <?php } ?>

        </ul>
    </nav>

</div>

</body>
</html>