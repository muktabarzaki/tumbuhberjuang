<?php
class UserProfile {
    public $firstname;
    public $lastname;
    public $phone;
    public $address;

    public function __construct($first, $last, $phone, $address) {
        $this->firstname = htmlspecialchars($first);
        $this->lastname = htmlspecialchars($last);
        $this->phone = htmlspecialchars($phone);
        $this->address = htmlspecialchars($address);
    }

    public function displayProfile() {
        echo "<div class='result-box'>";
        echo "<strong>Hi, my name is " . $this->firstname . " " . $this->lastname . "</strong><br><br>";
        echo "Phone Number : " . $this->phone . "<br>";
        echo "Address : " . $this->address . "<br>";
        echo "<a href='andhika.php' class='reset-link'>Reset Form</a>";
        echo "</div>";
    }
}

$isSubmitted = false;
$user = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new UserProfile($_POST['firstname'], $_POST['lastname'], $_POST['phone'], $_POST['address']);
    $isSubmitted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Andhika - Dark Theme</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            width: 100%;
            max-width: 450px;
            background-color: #1e1e1e;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border-top: 4px solid #bb86fc;
            box-sizing: border-box;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            background-color: #2d2d2d;
            border: 1px solid #333;
            color: #ffffff;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input[type="text"]:focus, textarea:focus {
            outline: none;
            border-color: #bb86fc;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #bb86fc;
            color: #121212;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        button:hover {
            background-color: #9d4edd;
            color: white;
        }
        .result-box {
            margin-top: 25px;
            padding: 20px;
            background-color: #2d2d2d;
            border-left: 4px solid #03dac6;
            border-radius: 4px;
            font-size: 14px;
            line-height: 1.6;
        }
        .reset-link {
            display: inline-block;
            margin-top: 15px;
            color: #cf6679;
            text-decoration: none;
            font-size: 13px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #888;
            text-decoration: none;
            font-size: 13px;
        }
        .back-link:hover {
            color: #bb86fc;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2 style="margin-top:0; color: #bb86fc; font-size: 22px; text-align:center;">User Data</h2>
        <form method="POST" action="">
            <input type="text" name="firstname" placeholder="Firstname" value="<?= isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : '' ?>" required>
            <input type="text" name="lastname" placeholder="Lastname" value="<?= isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : '' ?>" required>
            <input type="text" name="phone" placeholder="Phone Number" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>" required>
            <textarea name="address" placeholder="Address" rows="3" required><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>
            <button type="submit">Submit</button>
        </form>

        <?php 
        if ($isSubmitted && $user != null) {
            $user->displayProfile(); 
        }
        ?>
        
        <a href="index.php" class="back-link">&larr; Kembali ke Menu Utama</a>
    </div>

</body>
</html>