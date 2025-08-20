<!DOCTYPE html>
<html>
    <head>
        <title> UniSeeker - Log In </title>
        <meta name="viewport" content="width=device-width,inital-scale=1.0">
        <link rel="stylesheet" type="text/css" href="webprojcss.css">
        <link rel="icon" href="icon.png" type="image/icon type">
    </head>
    <body>
        
            <header>
              <h2 style="color: aliceblue;"> UNI SEEKER </h2>
            </header>
            
            
            <div class="signup"> 
                <form>    
                    <label> email </label>
                    <input type="text" name="email" required> <br>
                    <label> pass </label>
                    <input type="password" name="password" required> 
                    <input type="submit" value="submit" name="submit" class="sub">
		  

                </form>
                </div>


   <?php
		$con = mysqli_connect('localhost', 'root', '', 'users');
		if (!$con){
			die("Connection failed: ".mysqli_connect_error());	
		}
		
		
		if(isset($_POST['submit'])){
			$email = $_POST['email'];
			$password = $_POST['password'];

		$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
		$result = mysqli_query($con, $sql);
		
		if (mysqli_num_rows($result)==1){
			echo '<div class="msg"><h3> Login Successful! </h3></div>';
		} else {
			echo '<div class="msg"><h3> Invalid User or Password:  Login Failed </h3></div>';
		}}
		mysqli_close($con);


	?>

              
        
    </body>
</html>
