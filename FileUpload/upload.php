<?php

if (isset($_POST["upload"])) {

    if (
        !isset($_FILES["myfile"]) ||
        $_FILES["myfile"]["error"] !== UPLOAD_ERR_OK
    ) {

        die("File upload failed.");

    }

    $fileName = $_FILES["myfile"]["name"];

    $tmpName = $_FILES["myfile"]["tmp_name"];

    $fileSize = $_FILES["myfile"]["size"];

    $extension = strtolower(
        pathinfo($fileName, PATHINFO_EXTENSION)
    );

    $allowed = ["jpg", "jpeg", "png", "pdf"];

    if (!in_array($extension, $allowed, true)) {

        die("Invalid file type.");

    }

    if ($fileSize > 2 * 1024 * 1024) {

        die("File size must be below 2 MB.");

    }

    $uploadDir = __DIR__ . "/uploads/";

    if (!is_dir($uploadDir)) {

        mkdir($uploadDir, 0755, true);

    }

    $newName = bin2hex(random_bytes(16)) . "." . $extension;

    if (
        move_uploaded_file(
            $tmpName,
            $uploadDir . $newName
        )
    ) {

        echo "File uploaded successfully!";

    } else {

        echo "Upload failed.";

    }

}

?>