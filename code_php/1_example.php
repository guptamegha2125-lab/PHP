<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="1_example.css">
    <title>Document</title>
</head>
<body>
    <?php require_once 'process.php'; ?>
    <div class="row justify-content-center">
    <form action="process.php"method="Post">
        <div class="form-group">
         <Label>Name</Label><br>
         <input type="text" name="name" class="form-control "value="Enter your name"><br>
        </div>
        <div class="form-group">
         <Label>Location</Label><br>
         <input type="text" ,name="Location" class="form-control" value="Enter Your location"><br>
        </div>
        <div class="form-group">
        <button type="submit"  name="save" class="btn-btn-primary">Submit</button>
    </div>
    </form>
</div>
</body>
</html>