<?php
include "db.php";
$result=$conn->query("select * from menu");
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
            <div
                class="container col-6 my-3 "
            >
            <form action="" method="post">
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_CsWbufJc3BoizA7sxVqvuLnuvRAK_UN8TP0eY_OxNQ&s=10"
                                class="w-100 d-block"
                                alt="First slide"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsoHvZ3haKSq61PrJa4g_7od2Vd86Pzv24dpNv_SNZMg&s=10"
                                class="w-100 d-block"
                                alt="Second slide"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBrzqrGNjaAPbD4syfYC8f9g52W0Yy-TQmyTiu4SlVPQ&s=10 height=200px"
                                class="w-100 d-block"
                                alt="Third slide"
                            />
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
</div>

                <div
                    class="container col-7 p-5 border rounded shadow"
                >
                 <div
                    class="table-responsive"
                 >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">SrNo</th>
                                <th scope="col">DishName</th>
                                <th scope="col">Category</th>
                                <th scope="col">FoodType</th>
                                <th scope="col">Price</th>
                                <th scope="col">AvailableDate</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action1</th>
                                <th scope="col">Action2</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row=$result->fetch_assoc()){?>
                            <tr class="">
                                <td scope="row"><?=$row['id']?></td>
                                <td><?=$row['dish_name']?></td>
                                <td><?=$row['category']?></td>
                                <td><?=$row['food_type']?></td>
                                <td><?=$row['price']?></td>
                                <td><?=$row['available_date']?></td>
                                <td><?=$row['description']?></td>
                                <td><a
                                    name=""
                                    id="update"
                                    class="btn btn-primary"
                                    href="update.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td><a
                                    name=""
                                    id="delete"
                                    class="btn btn-primary"
                                    href="delete.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                 </div>
                 

                
                
                
                
            </form>
            
            </div>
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
