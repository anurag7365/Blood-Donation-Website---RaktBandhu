<?php

session_start();

$servername="localhost";
$username='root';
$password='';
$database_name='rakt';
$errors = array();

$db= mysqli_connect('localhost', 'root', '', 'rakt');

// if(!$db){
//     die("connection to this database failed due to". mysqli_connect_error());

// }
//echo "Success connecting to db";
if(isset($_POST['save']))
{
    // $fullname = $_POST['fullname'];
    // $mobile = $_POST['mobile'];
    // $age = $_POST['age'];
    // $blood_group = $_POST['bloodgroup'];

    $fullname = mysqli_real_escape_string($db, $_POST['fullname']);
    $mobile = mysqli_real_escape_string($db, $_POST['mobile']);
    $age = mysqli_real_escape_string($db, $_POST['age']);
    $blood_group = mysqli_real_escape_string($db, $_POST['bloodgroup']);


    //$sql_query="INSERT INTO donation (full_name, mobile_no, age, blood_group) VALUES ('$fullname', '$mobile', '$age', '$blood_group');";
    //echo $sql;
    
    $query = "INSERT INTO donation (full_name, mobile_no, age, blood_group) 
  			  VALUES('$fullname', '$mobile', '$age', '$blood_group')";
  	mysqli_query($db, $query);
    
    // if(mysqli_query($db, $query)){
    //     echo "successfully inserted";
    // }
    // else{
    //     echo "Error:" . $sql . "" . mysqli_error($db);
    // }


    $db->close();
}


?>

<!-- <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Donate Now</title>
    <link rel="shortcut icon" href="assets/images/WhatsApp Image 2024-03-01 at 13.55.45.jpeg" type="image/x-icon">
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Merriweather&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawsom-all.min.css">
    <link rel="stylesheet" href="assets/plugins/grid-gallery/css/grid-gallery.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            animation: colorChange 10s infinite alternate;
        }
        body{
            background-image: url(assets/gif/63eeeb6e74143b75dcab6ff3_HealthFundraising_Blog_Header.gif);
            
            background-repeat: repeat;
        }
        
        
        .form {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #110606;
            border-radius: 5px;
            color: red;
            box-shadow: 0 0 10px rgba(247, 244, 244, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
            color: rgb(18, 231, 132);
        
            size: 1.3rem;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
        }
        
        input[type="text"],
        input[type="tel"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #080707f8;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        button:hover {
            background-color: #0056b3;
        }
        
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 5px;
        }
        
        .popup-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        
        .close {
            position: absolute;
            top: 5px;
            right: 5px;
            font-size: 20px;
            cursor: pointer;
        }
        
        @keyframes colorChange {
            from { background-color: #f2f2f2; }
            to { background-color: #dff0d8; }
        }
        
        
    </style>
</head>
<body >
    
    <header class="continer-fluid ">
        <div class="header-top">
            <div class="container">
                <div class="row col-det">
                    
                </div>
            </div>
        </div>
        <div id="menu-jk" class="header-bottom">
            <div class="container">
                <div class="row nav-row">
                    <div class="col-md-3 logo">
                        <img src="assets/images/Raktabandhu logo2.jpeg" alt="">
                    </div>
                    <div class="col-md-9 nav-col">
                        <nav class="navbar navbar-expand-lg navbar-light">

                            <button
                                class="navbar-toggler"
                                type="button"
                                data-toggle="collapse"
                                data-target="#navbarNav"
                                aria-controls="navbarNav"
                                aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="index.html">Home
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="blog.html">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="about.html">About Us</a>
                                    </li>
                                   
                                    
                                    
                                    <li class="nav-item">
                                        <a class="nav-link" href="contact.html">Contact US</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>   
</body>
<main>
    <div class="form">
        <h1>Donation Form</h1>
        <form action="donation.php" method="post" id="donation_form" >
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter Your full name" required>
            </div>
            <div class="form-group">
                <label for="mobile">Mobile Number:</label>
                <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" placeholder="Enter mobile number" required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" min="18" placeholder="Enter age" required>
            </div>
            <div class="form-group">
                <label for="bloodgroup">Blood Group:</label>
                <select id="bloodgroup" name="bloodgroup" required>
                    <option value="" disabled selected>Select Blood Group</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>
            <button type="submit" class="btn" name="save">Submit</button>
        </form>
    </div>

    <div id="popup" class="popup">
        <div class="popup-content">
            <span class="close" onclick="closePopup()">&times;</span>
            <p>Donation Registration Successful!</p>
        </div>
    </div>
    <script>
        document.getElementById(donation_form).addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission
            showPopup();
            
        });
        
        
        function showPopup() {
            document.getElementById("popup").style.display = "block";
        }
        
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
        
    </script>

</main> -->


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Donate Now</title>
    <link rel="shortcut icon" href="assets/images/WhatsApp Image 2024-03-01 at 13.55.45.jpeg" type="image/x-icon">
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Merriweather&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawsom-all.min.css">
    <link rel="stylesheet" href="assets/plugins/grid-gallery/css/grid-gallery.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            animation: colorChange 10s infinite alternate;
        }
        body{
            background-image: url(assets/images/bloodadva.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            
        }
        
        
        .form {
            
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px  #110606;
            border-radius: 5px;
            color: rgba(15, 14, 14, 0.986);
            box-shadow: 0 0 10px rgba(247, 244, 244, 0.1);
            background-color: rgb(132, 165, 42);
        }
        
        .form-group {
            margin-bottom: 20px;
            color: rgb(20, 20, 20);
        
            size: 1.3rem;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
        }
        
        input[type="text"],
        input[type="tel"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px  #080707f8;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        button {
            width: 100%;
            padding: 10px;
            background-color: #ff0000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        button:hover {
            background-color: #e73737;
        }
        
        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 5px;
        }
        
        .popup-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
        
        .close {
            position: absolute;
            top: 5px;
            right: 5px;
            font-size: 20px;
            cursor: pointer;
        }
        
        @keyframes colorChange {
            from { background-color: #f2f2f2; }
            to { background-color: #dff0d8; }
        }
        
        
    </style>
</head>
<body >
    
    <header class="continer-fluid ">
        <div class="header-top">
            <div class="container">
                <div class="row col-det">
                    
                </div>
            </div>
        </div>
        <div id="menu-jk" class="header-bottom">
            <div class="container">
                <div class="row nav-row">
                    <div class="col-md-3 logo">
                        <img src="assets/images/Raktabandhu logo2.jpeg" alt="">
                    </div>
                    <div class="col-md-9 nav-col">
                        <nav class="navbar navbar-expand-lg navbar-light">

                            <button
                                class="navbar-toggler"
                                type="button"
                                data-toggle="collapse"
                                data-target="#navbarNav"
                                aria-controls="navbarNav"
                                aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="index.html">Home
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="blog.html">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="about.html">About Us</a>
                                    </li>
                                   
                                    
                                    
                                    <li class="nav-item">
                                        <a class="nav-link" href="contact.html">Contact US</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>   
</body>

<main>
    <div class="form">
        <h1 style="text-align: center;">Donar Form</h1>
        <form action="donation.php" method="post" id="donation-form">
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" placeholder="Enter Your full name" required>
            </div>
            <div class="form-group">
                <label for="mobile">Mobile Number:</label>
                <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" placeholder="Enter mobile number" required>
            </div>
            <div class="form-group">
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" min="18" placeholder="Enter age" required>
            </div>
            <div class="form-group">
                <label for="bloodgroup">Blood Group:</label>
                <select id="bloodgroup" name="bloodgroup" required>
                    <option value="" disabled selected>Select Blood Group</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>
            <div class="form-group">
                <label for="text">Blood Donation campaign name:</label>
                <input type="text" id="name" name="name" placeholder="Enter name" required>
            </div>
            <button type="submit" class="btn" name="save">Submit</button>
        </form>
    </div>

    <div id="popup" class="popup">
        <div class="popup-content">
            <span class="close" onclick="closePopup()">&times;</span>
            <p>Donation Registration Successful!</p>
        </div>
    </div>
    
    <script>
        document.getElementById('donation-form').addEventListener('submit', function(event) {
            // event.preventDefault(); // Prevent form submission
            showPopup();
        });
        
        function showPopup() {
            document.getElementById("popup").style.display = "block";
        }
        
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
        
    </script>

</main>





