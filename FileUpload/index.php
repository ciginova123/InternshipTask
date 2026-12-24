<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>

    <h2>File Upload Application</h2>

    <form action="upload.php" method="POST"
          enctype="multipart/form-data">

        <input type="file" name="myfile">

        <button type="submit" name="upload">
            Upload File
        </button>

    </form>

</body>
</html>