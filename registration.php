<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"],PASSWORD_BCRYPT);
    $mobile = $_POST["mobile"];
    $dob = $_POST["dob"];
    $food_preference = $_POST["food_preference"];
    $address = $_POST["address"];

    $sql = $conn -> prepare("Insert into users (name,email,password,mobile,dob,food_preference,address) values (?,?,?,?,?,?,?)"); 
    $sql -> bind_param("sssisss",$name,$email,$password,$mobile,$dob,$food_preference,$address);

    if(empty($name) || empty($email) || empty($password) || empty($mobile) || empty($dob) || empty($food_preference) || empty($address) ){
        echo "<script> alert('Please Enter All Fields.') </script>";
    } elseif(!filter_email){
        echo "<script> alert('Enter Correct Email. Eg: abc@gmail.com') </script>";
    } 
    elseif($sql -> execute()){
        header("location:login.php");
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body class="container" >
        <header>
            <div class="text-center fw-bold fst-italic p-3">
                <h2>Registartion Page</h2>               
            </div>
        </header>
        <main>
            <div class="container col-6 rounded shadow p-5 fw-light fst-italic" >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            id=""
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile Number</label>
                        <input
                            type="number"
                            class="form-control"
                            name="mobile"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Date of Birth</label>
                        <input type="date" name="dob" id="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Preference</label>
                        <select
                            class="form-select form-select-md"
                            name="food_preference"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Vegetarian">Vegetarian</option>
                            <option value="Non-Vegetarian">Non-Vegetarian</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-md"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="" rows="3"></textarea>
                    </div>
                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        Submit
                    </button>
                    
                </form>    
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
