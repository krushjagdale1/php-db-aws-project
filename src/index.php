<?php
require 'config/s3.php';  // AWS S3 client

// Fetch files from S3
$objects = $s3->listObjectsV2([
    'Bucket' => $bucket,
]);

$s3Files = $objects['Contents'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Krushna Jagdale | S3 Files Gallery</title>

<style>
body {
    min-height: 100vh;
    background: radial-gradient(circle at 20% 20%, #1e3c72, transparent 50%),
                radial-gradient(circle at 80% 80%, #00f2fe, transparent 50%),
                #050b18;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 40px;
    font-family: 'Inter', sans-serif;
    color: white;
}

h1 {
    margin-bottom: 30px;
}

.file-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    justify-content: center;
    width: 100%;
    max-width: 1000px;
}

.file-card {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    border-radius: 12px;
    width: 180px;
    text-align: center;
    transition: transform 0.3s;
}

.file-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,255,255,0.3);
}

.file-card a {
    color: #00f2fe;
    text-decoration: none;
    word-break: break-all;
}

</style>
</head>
<body>

<h1>📂 S3 Files Gallery</h1>

<div class="file-gallery">
<?php foreach ($s3Files as $file): 
    $url = $s3->getObjectUrl($bucket, $file['Key']); ?>
    <div class="file-card">
        <a href="<?= $url ?>" target="_blank"><?= $file['Key'] ?></a>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
