<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <form id="userForm" action="save.php" method="POST">
        <h2>Enquiry Form</h2>

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter full name">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" id="email" name="email" placeholder="Enter email">
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" id="phone" name="phone" placeholder="Enter phone number">
        </div>

        <button type="submit">Submit</button>

        <p><?php if(isset($massage)) echo $massage ;
         ?></p>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>