<?php
require '../config/db.php';
require '../config/s3.php';

// Success message after upload
$success = $_GET['success'] ?? false;

// Fetch files from S3
$objects = $s3->listObjectsV2([
    'Bucket' => $bucket,
]);

$s3Files = $objects['Contents'] ?? [];
?>
