<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (
        !isset($_FILES['profile']) ||
        $_FILES['profile']['error'] !== UPLOAD_ERR_OK
    ) {

        die("File Upload Failed");

    }

    $file = $_FILES['profile'];


    if ($file['size'] > 2 * 1024 * 1024) {

        die("File Size Must Be Below 2 MB");

    }


    $imageInfo = getimagesize($file['tmp_name']);

    print_r($imageInfo);

    if ($imageInfo === false) {

        die("Only Valid Images Are Allowed");

    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $mimeType = $imageInfo['mime'];

    echo "MimeType: ". $mimeType;

    if (!isset($allowedTypes[$mimeType])) {

        die("Invalid Image Format");

    }

    $extension = $allowedTypes[$mimeType];

    $newName = bin2hex(random_bytes(16))
        . "." . $extension;

    $destination = __DIR__ . "/uploads/" . $newName;

     echo "Extension: ". $extension;
     echo "NewName: ". $newName;
     echo "Destination: ". $destination;

    // Move uploaded file

    if (
        move_uploaded_file(
            $file['tmp_name'],
            $destination
        )
    ) {

        echo "Profile Picture Uploaded Successfully";

        echo "<br><br>";

        echo '<img src="uploads/'
            . htmlspecialchars($newName)
            . '" width="200">';

    } else {

        echo "Upload Failed";

    }

}

?>