<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Deteksi Usia Menggunakan Foto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
          <h4>Deteksi Usia Menggunakan Foto</h4>
        </div>
        <div class="card-body">
          <form action="detect.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="image" class="form-label">Unggah Foto Wajah Anda :</label>
              <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-success">Deteksi Sekarang</button>
            </div>
          </form>
        </div>
        <div class="card-footer text-center small text-muted">
          Apakah Kalian Kelihatan Tua Atau Muda ?
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
