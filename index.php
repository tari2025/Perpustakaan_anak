<?php
include 'koneksi.php';

$kategori =
mysqli_query($conn,"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wonderland Kids Library</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="header text-center">

<h1>
📚 Wonderland Kids Library
</h1>

<p>
Perpustakaan Digital Anak
</p>

</div>

<div class="container mt-5">

<h2 class="mb-4">
📖 Kategori Buku
</h2>

<div class="row g-4">

<?php while($k = mysqli_fetch_array($kategori)) { ?>

<div class="col-md-3">

<a
href="kategori.php?id=<?php echo $k['id_category']; ?>"
class="text-decoration-none">

<div class="kategori-card">

<h3>
<?php echo $k['nama_category']; ?>
</h3>

</div>

</a>

</div>

<?php } ?>

</div>

</div>

</body>
</html>