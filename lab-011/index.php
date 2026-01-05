<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload File</title>
</head>
<body>
  <h1>Upload File dengan PHP</h1>
  <form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="file_upload">

    <button type="submit">Kirim</button>
  </form>
</body>
</html>