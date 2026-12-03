<?php
include('db.php');
	// initializing variables
	$email    = "";
	$errors = array(); 

if(isset($_POST['register-btn'])){
	$fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    // $secondname = mysqli_real_escape_string($con, $_POST['secondname']);
	$userphone = mysqli_real_escape_string($con, $_POST['userphone']);
    $email = mysqli_real_escape_string($con, strtolower($_POST['useremail']));
	$password_1 = mysqli_real_escape_string($con, $_POST['userpassword_1']);
	$password_2 = mysqli_real_escape_string($con, $_POST['userpassword_2']);

	//Form Vaidation
	if(empty($fullname)){ 
		array_push($errors, "<span class='alert-danger'>Full Name is required</span>");
		}
    // if(empty($secondname)){ 
    //     array_push($errors, "<span class='alert-danger'>Second Name is required</span>");
    // }
	if(empty($userphone)){ 
		array_push($errors, "<span class='alert-danger'>Phone number is required</span>");
		}
	if(empty($email)){ 
		array_push($errors, "<span class='alert-danger'>Email is required</span>");
		}
	if(empty($password_1)){ 
		array_push($errors, "<span class='alert-danger'>Password is required</span>");
		}
	if($password_1 != $password_2){ 
		array_push($errors, "<span class='alert-danger'>Two passwords should be matched</span>");
	}

	$user_check_query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
	$result = mysqli_query($con, $user_check_query);
	$user = mysqli_fetch_assoc($result);

	if ($user) {
	    if ($user['email'] === $email) {
	      array_push($errors, "<span class='alert-danger'>This email is already used</span>");
	    }
	  }

  // Finally, register user if there are no errors in the form
  if (count($errors) == 0) {
  	$password = md5($password_1);//encrypt the password before saving in the database

  	$query = "INSERT INTO users (fullname, phone, email, userpassword) 
  			  VALUES('$fullname', '$userphone', '$email', '$password')";
  	mysqli_query($con, $query);
  	$_SESSION['email'] = $email;
  	$_SESSION['success'] = "You are now logged in";
  	echo "<meta http-equiv='refresh' content='0'>";
  	header('location: login.php');
  }
}


?>