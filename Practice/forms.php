<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Forms</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php
    include('functions.php');
    //Variables that will hold the valid input
    $Firstname = $Lastname = $Middle_Init = $Age = "";
    //Variables that will hold errors
    $FirstnameErr = $LastnameErr = $Middle_InitErr = $AgeErr = "";
    $Filename = "forms.php";
  
    if($_SERVER['REQUEST_METHOD'] == "POST") {
        if(isset($_REQUEST["submit-btn"])) {

            echo "<script>alert('Select Ok to proceed');</script>" . "<br>";
            if(empty($_POST["Username"])) {
                $FirstnameErr = "Cannot be empty please fill this form!";
            }
            else{
                $Firstname = test_input($_POST["Firstname"]);
            }
            if(empty($_POST["Lastname"])){
                $LastnameErr = "Please fill this form!";
            }
            else{
                $Lastname = test_input($_REQUEST["Lastname"]);
            }

            if($_POST["Age"] < 18) {
                $AgeErr = "You are restricted! "."<br>";
            } 
            else{
                $Age = test_input($_POST["Age"]);
            }
          function Middle_init($middle = "") {
            global $Middle_Init;
            if(!empty($_POST["Middle"])) {
                $middle = $Middle_Init;            
                return test_input($middle);
            }
          }
        }
      } 
    else if(!file_exists($Filename)) {
        Error();
    }
?>   
<main class=content>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>"autocomplete="off" >
        <br>

        <label>Username</label>
        <input type="text" name="Firstname" value="<?php echo htmlspecialchars($Firstname,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8',false)?>"><br>
        <span  class="Error"><?php echo htmlspecialchars($FirstnameErr, ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8',false);?></span>

        <br>

        <label>Lastname</label>
        <input type="text" name="Lastname" value="<?php echo htmlspecialchars($Lastname,ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8',false)?>"><br>
        <span class="Error"><?php echo htmlspecialchars($LastnameErr, ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8',false);?></span>
        <br>
        <br>
        <label>Middle Initial</label>
        <input type="text" name="Middle" maxlength="1"><br>
        <span class="Optional"><?php echo"(Optional)";?></span>
        <br>
        <br>
        <label>Age</label>
        <input type="number" name="Age" min="18" max="99"><br>
        <span class="Error"><?php echo htmlspecialchars($Age, ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8',false);?></span>
          <br>
          <br>
          <textarea name="comments" rows="5" cols="50">
            What can you say with our product?
          </textarea>
          <br>
          <span class="Option">(Optional)</span>
          <br>
          <br>
          <label>Select your State</label>
          <br>
            <select name="State">
                <option value="Malaysia">Malaysia</option>
                <option value="Philippines">Philippines</option>
                <option value="Japan">Japan</option>
            </select>
        <div>
            <input type="submit" name="submit-btn" value="submit">
        </div>    
    </form>
    <br>
    <hr>
</main>    
</body>
</html>