<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
       body {
    margin: 0;
    padding: 0;
    background: #ADD8E6;
    font-family: Arial, Helvetica, sans-serif;
}

/* Center the form */
.form-div {
    background-color: white;
    width: 600px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* Table spacing */
table {
    width: 100%;
    border-collapse: collapse;
}

td {
    padding: 12px 10px;
}

/* Label styling */
label {
    font-weight: bold;
    font-size: 15px;
}

/* Input Styling */
input[type="text"],
input[type="email"],
input[type="number"],
input[type="date"],
select,
textarea {
    width: 95%;
    padding: 10px;
    border: 1px solid #aaa;
    border-radius: 6px;
    outline: none;
}

/* Input Focus Effect */
input:focus,
textarea:focus,
select:focus {
    border-color: #2575fc;
    box-shadow: 0 0 5px rgba(37,117,252,0.5);
}

/* Submit & Reset Buttons */
input[type="submit"],
input[type="reset"] {
    width: 120px;
    padding: 10px;
    border: none;
    background: #2575fc;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}

input[type="reset"] {
    background: #ff4d4d;
}

input[type="submit"]:hover {
    background: #1e63d8;
}

input[type="reset"]:hover {
    background: #e63939;
}


    </style>
</head>
<body>

<form method="POST" class="form-div">

<table id="valid">

   <tr>
      <td><label>First Name</label></td>
      <td><input type="text" name="first"></td>
   </tr>

   <tr>
      <td><label>Last Name</label></td>
      <td><input type="text" name="last"></td>
   </tr>

   <tr>
      <td><label>Date of Birth</label></td>
      <td><input type="date" name="dob"></td>
   </tr>

   <tr>
      <td><label>Email ID</label></td>
      <td><input type="email" name="email"></td>
   </tr>

   <tr>
      <td><label>Mobile Number</label></td>
      <td><input type="number" name="num"></td>
   </tr>

   <tr>
      <td><label>Gender</label></td>
      <td>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
      </td>
   </tr>

   <tr>
      <td><label>Address</label></td>
      <td><textarea name="textarea"></textarea></td>
   </tr>

   <tr>
      <td><label>City</label></td>
      <td><input type="text" name="city"></td>
   </tr>

   <tr>
      <td><label>Country</label></td>
      <td><input type="text" name="country"></td>
   </tr>

   <tr>
      <td><label>Hobbies</label></td>
      <td>
        <input type="checkbox" name="hobbies[]" value="Drawing"> Drawing
        <input type="checkbox" name="hobbies[]" value="Singing"> Singing
        <input type="checkbox" name="hobbies[]" value="Cricket"> Cricket
        <input type="checkbox" name="hobbies[]" value="Football"> Football
      </td>
   </tr>

   <tr>
      <td><label>Courses</label></td>
      <td>
         <select name="course">
           <option>Select</option>
           <option>BHM</option>
           <option>BBA</option>
           <option>BCSIT</option>
           <option>MBA</option>
         </select>
      </td>
   </tr>

   <tr>
     <td><input type="submit"></td>
     <td><input type="reset"></td>
   </tr>

</table>
</form>
<?php



$servername="localhost";
$username="root";
$password="";
$database="collegedatabase";

$conn = mysqli_connect($servername,$username,$password,$database);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $first = $_POST['first'];
    $last = $_POST['last'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $num = $_POST['num'];
    $gen = $_POST['gender'];
    $address = $_POST['textarea'];
    $city = $_POST['city'];
    $country = $_POST['country'];
    

    $hobbies = implode(",", $_POST['hobbies']);

    $courses = $_POST['course'];

    $sql = "INSERT INTO collegetable 
    (first,last,dob,email,num,gender,address,city,country,hobbies,courses) 
    VALUES 
    ('$first','$last','$dob','$email','$num','$gen','$address','$city','$country','$hobbies','$courses')";


    if(mysqli_query($conn,$sql)){
        echo "Successfully inserted";
        echo "<div>hello</div>"
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

</body>
</html>
