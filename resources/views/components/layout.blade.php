<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<style>
  body {
    background-image: url('https://t3.ftcdn.net/jpg/02/36/66/30/360_F_236663023_rWzCTBGv3OI4TeUsb6MqiZzFgnROq5YX.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
  }

  .form-container {
    background-color: white;
    border-radius: 10px;
    border: 2px solid black;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
  }
</style>

<div class="container">
    <div class="row my-4">
        <div class="col-md-8 mx-auto p-4 form-container">

            <h1 class="text-center">Personal Profile Generator</h1>

            <form action="profile.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" name="age" id="age" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="course" class="form-label">Course</label>
                    <input type="text" name="course" id="course" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email_address" class="form-label">Email Address</label>
                    <input type="email" name="email_address" id="email_address" class="form-control" required placeholder="@gmail.com">
                </div>

                <h5>Gender</h5>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="gender" id="male" value="Male" required>
                    <label for="male" class="form-check-label">Male</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="gender" id="female" value="Female">
                    <label for="female" class="form-check-label">Female</label>
                </div>

                <h5 class="mt-3">Select Your Hobbies (at least 5)</h5>
                <div class="mb-2">
                    <input type="text" name="hobbies[]" class="form-control" placeholder="Hobby 1">
                </div>
                <div class="mb-2">
                    <input type="text" name="hobbies[]" class="form-control" placeholder="Hobby 2">
                </div>
                <div class="mb-2">
                    <input type="text" name="hobbies[]" class="form-control" placeholder="Hobby 3">
                </div>
                <div class="mb-2">
                    <input type="text" name="hobbies[]" class="form-control" placeholder="Hobby 4">
                </div>
                <div class="mb-2">
                    <input type="text" name="hobbies[]" class="form-control" placeholder="Hobby 5">
                </div>

                <div class="mt-3">
                    <label class="form-label">Short Biography</label>
                    <textarea name="bio" class="form-control" rows="4"></textarea>
                </div>

                <div class="mt-3">
                    <label for="fileToUpload" class="form-label">Upload File</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                </div>
                <div class="mt-4">
                    <input type="submit" name="submit" value="Submit Form" class="btn btn-primary w-100">
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>