<?php

session_start();

$servername="localhost";
$username='root';
$password="";
$database_name="blood donation";

$db= mysqli_connect('localhost', 'root', '', 'rakt');

if(!$db){
    die("connection to this database failed due to". mysqli_connect_error());

}
//echo "Success connecting to db";
if(isset($_POST['save1']))
{
    // $name = $_POST['name'];
    // $email = $_POST['email'];
    // $phone = $_POST['phone'];z
    // $bloodGroup = $_POST['blood_group'];
    // $appointmentDate = $_POST['appointment_date'];
    // $appointmentTime = $_POST['appointment_time'];
    // $address = $_POST['address'];


    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $bloodGroup = mysqli_real_escape_string($db, $_POST['blood_group']);
    $appointmentDate = mysqli_real_escape_string($db, $_POST['appointment-date']);
    $appointmenttime = mysqli_real_escape_string($db, $_POST['appointment-time']);
    $address = mysqli_real_escape_string($db, $_POST['address']);


    // $sql_query="INSERT INTO trip (name,email, phone, blood_group, appointment_date, appointment_time, address) VALUES ('$name', '$email', '$phone', '$blood_group', '$appointmentDate', '$appointmentTime', '$address' ";
    // echo $sql;

    $query = "INSERT INTO appoinment (name,email, phone, blood_group, appointment_date, appointment_time, address) 
  			  VALUES('$name', '$email', '$phone', '$bloodGroup', '$appointmentDate', '$appointmenttime', '$address')";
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
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BOOK APPOINTMENT!!</title>
    <link rel="shortcut icon" href="assets/images/WhatsApp Image 2024-03-01 at 13.55.45.jpeg" type="image/x-icon">
    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Merriweather&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawsom-all.min.css">
    <link rel="stylesheet" href="assets/plugins/grid-gallery/css/grid-gallery.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
    <style>
        body{
            background-image: url(assets/images/slider/slide-02.jpg);
            
            background-repeat: repeat;
        }
        .Rahul {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.11);
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
        }
        
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: whitesmoke;
        }
        
        .form-group {
            margin-bottom: 20px;
            color: white;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #45a049;
        }
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .popup-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }
        
        .close {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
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
            
                <div class="Rahul">
                    <h1> Consumer Appointment</h1>
                    <form action="appoint.php" method="post" >
                        <div class="form-group">
                            <label for="fullname">Full Name:</label>
                            <input type="text" id="fullname" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="bloodgroup">Blood Group:</label>
                            <select id="bloodgroup" name="blood_group" required>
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
                            <label for="appointment-date">Appointment Date:</label>
                            <input type="date" id="appointment-date" name="appointment-date" required>
                        </div>
                        <div class="form-group">
                            <label for="appointment-Time">Appointment Time:</label>
                            <input type="time" name="appointment-time"required >
                        </div>
                        <div class="form-group">
                            <label for="additional-notes">Address:</label>
                            <textarea id="additional-notes" name="address" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn" name="save1" >Submit</button>
                    </form>
                </div>
                <div id="popup" class="popup">
                    <div class="popup-content">
                        <span class="close" onclick="closePopup()">&times;</span>
                        <p>Appointment Completed! Visit address of blood bank</p>
                    </div>


            <script>
                function submitForm() {
                    // Here, you can add AJAX to submit form data to the server
                    // For this example, we will just show the popup
                    showPopup();
                }
        
                function showPopup() {
                    document.getElementById("popup").style.display = "block";
                }
        
                function closePopup() {
                    document.getElementById("popup").style.display = "none";
                }
            </script>
            
                   
        </header>
        




