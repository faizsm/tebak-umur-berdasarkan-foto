<?php
$api_key = "6yJ6dV5gXkjEsT03mxr3TBtgMtBe96Jp";      // Ganti dengan API Key dari Face++
$api_secret = "-Fn-KaowhGT0VX1xZbnhiLMBpgkN_zxs"; // Ganti dengan API Secret
$api_url = "https://api-us.faceplusplus.com/facepp/v3/detect";

$age = null;
$error = null;
$comment = "";
$image_url = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image']['tmp_name'])) {
    $upload_dir = "uploads/";
    $filename = uniqid() . "_" . $_FILES['image']['name'];
    $target_path = $upload_dir . basename($filename);

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $error = "Gagal mengunggah gambar.";
    } else {
        $image_url = $target_path;

        $data = [
            'api_key' => $api_key,
            'api_secret' => $api_secret,
            'return_attributes' => 'age',
        ];

        $curl_file = new CURLFile($image_url);
        $data['image_file'] = $curl_file;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!empty($result['faces'][0]['attributes']['age']['value'])) {
            $age = $result['faces'][0]['attributes']['age']['value'];

            // Komentar lucu sesuai usia
            if ($age < 18) {
                $comment = "Wow, kamu masih terlihat sangat muda!";
            } elseif ($age < 30) {
                $comment = "Kamu terlihat muda dan enerjik!";
            } elseif ($age <= 45) {
                $comment = "Hmm... Dewasa tapi tetap kece!";
            } else {
                $comment = "Wah, berwibawa banget! Tetap sehat ya!";
            }
        } else {
            $error = "Wajah tidak terdeteksi. Coba unggah gambar yang lebih jelas.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Deteksi Usia Wajah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-success text-white text-center rounded-top-4">
          <h4>Hasil Deteksi Usia Wajah</h4>
        </div>
        <div class="card-body text-center">
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
            <a href="index.php" class="btn btn-outline-danger mt-3">Kembali</a>
          <?php elseif ($age): ?>
            <img src="<?= $image_url ?>" class="img-fluid rounded shadow mb-3" alt="Foto Wajah" style="max-height: 300px;">
            <div class="alert alert-info">
              <h5>Perkiraan usia wajah adalah:</h5>
              <h2><span class="badge bg-primary"><?= $age ?> tahun</span></h2>
              <p class="mt-3"><?= $comment ?></p>
            </div>
            <a href="index.php" class="btn btn-outline-primary mt-3">Coba Lagi</a>
          <?php else: ?>
            <div class="alert alert-warning">Silakan unggah gambar dari <a href="index.php">form awal</a>.</div>
          <?php endif; ?>
        </div>
        <div class="card-footer text-center small text-muted">

        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
