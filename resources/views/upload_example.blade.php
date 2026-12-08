
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Example</title>
</head>
<body>
    <h1>Upload File</h1>

    <form action="/upload-example" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="avatar">Choose File:</label>
        <input type="file" name="avatar" id="avatar" required>

        <button type="submit">Upload</button>
    </form>
</body>
</html>
