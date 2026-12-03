<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name = $_POST['name'];
    $cat=$_POST['cat'];
    $food=$_POST['food'];
    $price =$_POST['price'];
    $date= $_POST['date'];
    $desc=$_POST['text'];
    $sql=$conn->prepare("insert into menu (dish_name,category,food_type,price,available_date,description) values(?,?,?,?,?,?)");
    $sql->bind_param('sssdss',$name,$cat,$food,$price,$date,$desc);
    if(empty($name)||empty($cat)||empty($food)||empty($price)||empty($date)||empty($desc)){
         echo "<script> alert('Please fields the menu item');</script>";
    }elseif ($sql->execute()){
        header("Location:dashboard.php");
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Restaurant Menu Management</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="insert.php" aria-current="page"
                                    > Hello! <?=$_SESSION['name']?>
                                   </a
                                >
                        </ul>
                        <a
                            name=""
                            id=""
                            class="btn btn-outline-success my-2 my-sm-1 "
                            href="insert.php"
                            role="button"
                            >AddMenu</a
                        >
                        
                            </button>
                          <a
                            name=""
                            id=""
                            class="btn btn-outline-success my-2 my-sm-1 "
                            href="logout.php"
                            role="button"
                            >Logout</a
                          >
                          
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <h3 class="text-center">Add Menu Item</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">DishName</label>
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
                    <label for="" class="form-label">Category</label>
                    <input
                        type="text"
                        class="form-control"
                        name="cat"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">FoodType</label>
                    <select
                        class="form-select form-select-lg"
                        name="food"
                        id=""
                    >
                        <option selected>Select one</option>
                        <option value="Vegetarian">Vegetarian</option>
                        <option value="Non-Vegetarian">Non-Vegetarian</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input
                        type="number"
                        class="form-control"
                        name="price"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">AvailableDate</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Description</label>
                    <input
                        type="text"
                        class="form-control"
                        name="text"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>
                
                <button
                    type="submit"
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
