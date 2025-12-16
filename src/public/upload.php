<?php
include '../config/db.php';
include '../config/s3.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$fileName = time() . "_" . $_FILES['file']['name'];
$tmpFile  = $_FILES['file']['tmp_name'];

$upload = $s3->putObject([
    'Bucket' => $bucket,
    'Key' => $fileName,
    'SourceFile' => $tmpFile
]);

$fileUrl = $upload['ObjectURL'];

$stmt = $conn->prepare(
  "INSERT INTO submissions (name,email,message,file_name,file_url)
   VALUES (?,?,?,?,?)"
);
$stmt->bind_param("sssss", $name, $email, $message, $fileName, $fileUrl);
$stmt->execute();

header("Location: index.php");
