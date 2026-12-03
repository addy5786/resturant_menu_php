<?php 
include "db.php";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=password_hash($_POST['pass'],PASSWORD_BCRYPT);
    $phone=$_POST['phone'];
    $dob = $_POST['dob'];
    $food=$_POST["food"];
    $city = $_POST["city"];
    $address = $_POST['address'];

    $sql = $conn->prepare("insert into users(name,email,password,phone,dob,food_preference,city,address) values(?,?,?,?,?,?,?,?)");
    $sql->bind_param("ssssssss",$name,$email,$pass,$phone,$dob,$food,$city,$address);
    if(empty($name)||empty($email)||empty($pass)||empty($phone)||empty($dob)||empty($food)||empty($city)||empty($address)){
        echo "<script> alert('All Fields are required');</script>"; 
    } elseif($sql->execute()){
    header("Location:login.php");
    exit();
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

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center">Register with Us</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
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
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="pass"
                        id=""
                        placeholder=""
                    />
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label">Mobile Number:</label>
                    <input
                        type="text"
                        class="form-control"
                        name="phone"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">DOB</label>
                    <input
                        type="date"
                        class="form-control"
                        name="dob"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Food Preference</label>
                    <select
                        class="form-select form-select-lg"
                        name="food"
                        id=""
                    >
                        <option selected>Select one</option>
                        <option value="vegetarian">Vegetarian</option>
                        <option value="non-vegetarian">Non-Vegetarian</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <select
                        class="form-select form-select-lg"
                        name="city"
                        id=""
                    >
                        <option selected>Select one</option>
                        <option value="pune">Pune</option>
                        <option value="nashik">Nashik</option>
                        <option value="mumbai">Mumbai</option>
                    </select>
                </div>
                
                
                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <input
                        type="text"
                        class="form-control"
                        name="address"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <button
                    type="Submit"
                    class="btn btn-primary"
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
