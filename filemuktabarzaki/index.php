<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Muktabar - Glassmorphism</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Latar belakang gradasi animasi */
            background: linear-gradient(45deg, #ff9a9e, #fecfef, #a1c4fd, #c2e9fb);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Efek Kaca (Glassmorphism) */
        .container {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            padding: 40px 30px;
            box-sizing: border-box;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            color: #333;
            transition: all 0.3s;
        }

        input[type="text"]::placeholder, textarea::placeholder {
            color: #666;
        }

        input[type="text"]:focus, textarea:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.7);
            border-color: #fff;
            box-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.8);
            color: #333;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        button:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
        }

        .hasil {
            margin-top: 25px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            font-size: 14px;
            line-height: 1.6;
            color: #222;
        }

        .hasil p {
            margin: 5px 0;
        }

        .hasil a {
            display: inline-block;
            margin-top: 15px;
            padding: 5px 10px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 5px;
            color: #333;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .hasil a:hover {
            background: rgba(255, 255, 255, 0.8);
        }

        .link-kembali {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #444;
            text-decoration: none;
            font-weight: 500;
        }

        .link-kembali:hover {
            color: #000;
        }
    </style>
</head>
<body>

<div class="container">
    <form method="POST">
        <div class="form-group">
            <input type="text" name="firstname" placeholder="Firstname" required>
        </div>
        <div class="form-group">
            <input type="text" name="lastname" placeholder="Lastname" required>
        </div>
        <div class="form-group">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>
        <div class="form-group">
            <textarea name="address" placeholder="Address" required></textarea>
        </div>
        <button type="submit" name="submit">Submit</button>
    </form>

    <div class="hasil">
        <?php
        if(isset($_POST['submit'])){
            include "proses.php";

            $data = new Data(
                $_POST['firstname'],
                $_POST['lastname'],
                $_POST['phone'],
                $_POST['address']
            );

            echo $data->tampil();
        }
        ?>
    </div>

    <a href="../index.php" class="link-kembali">&larr; Kembali ke Menu Utama</a>
</div>

</body>
</html>