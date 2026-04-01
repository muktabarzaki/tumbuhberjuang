<?php
class UserProfile {
    public $firstName;
    public $lastName;
    public $phoneNumber;
    public $address;

    public function __construct($firstName, $lastName, $phoneNumber, $address) {
        $this->firstName = htmlspecialchars($firstName);
        $this->lastName = htmlspecialchars($lastName);
        $this->phoneNumber = htmlspecialchars($phoneNumber);
        $this->address = htmlspecialchars($address);
    }

    public function getFullName() {
        return $this->firstName . " " . $this->lastName;
    }
}

$user = null; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new UserProfile(
        $_POST['firstname'], 
        $_POST['lastname'], 
        $_POST['phone'], 
        $_POST['address']
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Hafizh - Soft Theme</title>
    <style>
        body { 
            font-family: 'Helvetica Neue', Arial, sans-serif; 
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            display: flex; 
            justify-content: center; 
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container { 
            width: 100%;
            max-width: 420px; 
            background: #ffffff;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            box-sizing: border-box;
        }
        .form-group { 
            margin-bottom: 18px; 
        }
        .form-group input, .form-group textarea { 
            width: 100%; 
            padding: 15px; 
            background-color: #f8f9fa;
            border: 2px solid transparent; 
            border-radius: 12px; 
            box-sizing: border-box; 
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-group input:focus, .form-group textarea:focus {
            background-color: #ffffff;
            border-color: #ff9a9e;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 154, 158, 0.1);
        }
        .btn-submit { 
            background: linear-gradient(to right, #ff9a9e 0%, #fecfef 99%, #fecfef 100%);
            color: #d81b60; 
            font-weight: bold;
            border: none; 
            padding: 15px; 
            border-radius: 12px; 
            cursor: pointer; 
            width: 100%;
            font-size: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
        }
        .result-container { 
            margin-top: 25px; 
            padding: 20px;
            background-color: #fff0f3;
            border-radius: 12px;
            color: #4a4a4a; 
            line-height: 1.8; 
            font-size: 14px;
        }
        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 13px;
        }
        .links a {
            color: #888;
            text-decoration: none;
        }
        .links a:hover {
            color: #ff9a9e;
        }
    </style>
</head>
<body>

<div class="container">
    <form method="POST" action="">
        <div class="form-group">
            <input type="text" name="firstname" placeholder="Firstname" value="<?= isset($_POST['firstname']) ? $_POST['firstname'] : '' ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="lastname" placeholder="Lastname" value="<?= isset($_POST['lastname']) ? $_POST['lastname'] : '' ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="phone" placeholder="Phone Number" value="<?= isset($_POST['phone']) ? $_POST['phone'] : '' ?>" required>
        </div>
        <div class="form-group">
            <textarea name="address" placeholder="Address" rows="3" required><?= isset($_POST['address']) ? $_POST['address'] : '' ?></textarea>
        </div>
        <button type="submit" class="btn-submit">Submit</button>
    </form>

    <?php if ($user != null): ?>
        <div class="result-container">
            <strong>Hi, my name is <?= $user->getFullName() ?></strong><br>
            Phone Number : <?= $user->phoneNumber ?><br>
            Address : <?= $user->address ?>
        </div>
    <?php endif; ?>

    <div class="links">
        <a href="index.php">&larr; Kembali</a>
        <a href="hafizh.php">Reset Form &#8635;</a>
    </div>
</div>

</body>
</html>