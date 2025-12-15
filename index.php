<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Repair System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
            color: #333;
        }
        p {
            margin-bottom: 30px;
            color: #555;
        }
        a.button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }
        a.button:hover {
            background-color: #0056b3;
        }
        @media (max-width: 500px) {
            .container {
                width: 90%;
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to School Repair</h1>
        <p>Sistem pelaporan kerusakan fasilitas sekolah</p>
        <a href="login.php" class="button">Login</a>
    </div>
</body>
</html>
