<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="api/upload_photo" enctype="multipart/form-data">
        @csrf
        <dir>
            <input type="text" name="driverId" value="1">
            <input type="text" name="ordeerId" id="orderId" value="5">
            <input type="file" name="photo" id="photo">
        </dir>
        <input type="submit" value="Submit">
    </form>
</body>
</html>