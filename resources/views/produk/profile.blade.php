<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>User Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }
        .profile-info {
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center">
            <img src="https://via.placeholder.com/150" alt="Profile Picture" class="profile-picture">
            <h2 class="mt-3">{{ $user->username }}</h2>
            <p class="text-muted">{{ $user->alamat }}</p>
            <p class="text-muted">{{ $user->phone }}</p>
            {{-- <button class="btn btn-primary">Follow</button>
            <button class="btn btn-outline-primary">Message</button> --}}
        </div>

        <hr>

        {{-- <div class="profile-info">
            <h4>About Me</h4>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed varius sapien nec lorem ullamcorper, ac sollicitudin purus gravida.</p>
        </div>

        <div class="profile-info">
            <h4>Contact Information</h4>
            <p>Email: john.doe@example.com</p>
            <p>Phone: {{ $user->phone }}</p>
            <p>Address: Bay Area, San Francisco, CA</p>
        </div>

        <div class="profile-info">
            <h4>Social Media</h4>
            <p>Website: <a href="https://example.com">example.com</a></p>
            <p>Github: <a href="https://github.com/johndoe">johndoe</a></p>
            <p>Twitter: <a href="https://twitter.com/johndoe">@johndoe</a></p>
            <p>Instagram: <a href="https://instagram.com/johndoe">@johndoe</a></p>
            <p>Facebook: <a href="https://facebook.com/johndoe">johndoe</a></p>
        </div>
    </div> --}}
</body>
</html>
