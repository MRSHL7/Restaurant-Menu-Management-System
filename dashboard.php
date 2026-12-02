<?php

include "db.php";

$result = $conn -> query("Select * from menu");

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
        <style>
            
        </style>

    </head>

    <body>
        <header>
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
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
                                <a class="nav-link active" href="dashboard.php" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="insert.php">Add Menu</a>
                            </li>
                        </ul>
                        <form class="d-flex my-3 p-4 my-lg-0">
                            <a
                                name=""
                                id=""
                                class="btn btn-danger"
                                href="csv.php"
                                role="button"
                                >Generate PDF</a
                            > 
                        </form>
                        <form class="d-flex my-3 p-4 my-lg-0">
                            <a
                                name=""
                                id=""
                                class="btn btn-danger"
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
                class="container p-3 fw-bold fst-italic"
            >
                <h3>Welcome <?php echo $_SESSION['name']; ?></h3>
            </div>
            
            <div class="container col-6 p-5">
                <div id="carouselId" class="carousel slide " data-bs-ride="carousel">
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
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhxKS4tLcjXvNLtjGefHJY7LA2XWNcVMHLHDqIEXUu-A&s=10"
                                class="w-100 h-100 d-block"
                                alt="First slide"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2chVd6OAQlgaFtRgH5MZG3A8z7vPw8YEHJLoVulys7Q&s=10"
                                class="w-100 h-100 d-block"
                                alt="Second slide"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCmCWsSWX4MpvqYtV5iqEcnybF1xWKHsVvsSyNjOUIog&s=10"
                                class="w-100 h-100 d-block"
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
            
            <div class="container col-6 p-5">
                
                <div
                    class="table-responsive" 
                >
                    <table
                        class="table table-warning table-bordered rounded" 
                    >
                        <thead>
                            <tr>
                                <th scope="col">Menu ID</th>
                                <th scope="col">Dish Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Food Type</th>
                                <th scope="col">Price</th>
                                <th scope="col">Available Date</th>
                                <th scope="col">Description</th>
                                <th scope="col">Update</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php while($row = $result -> fetch_assoc()) { ?>
                                <tr>
                                <td> <?php echo $row['menu_id'] ?> </td>
                                <td> <?php echo  $row['dish_name'] ?> </td>
                                <td> <?php echo  $row['category'] ?> </td>
                                <td> <?php echo  $row['food_type'] ?> </td>
                                <td> <?php echo  $row['price'] ?> </td>
                                <td> <?php echo  $row['available_date'] ?> </td>
                                <td> <?php echo  $row['description'] ?> </td>
                                <td> <a
                                    name=""
                                    id=""
                                    class="btn btn-danger"
                                    href="update.php?menu_id=<?= $row['menu_id'] ?>"
                                    role="button"
                                    >Update</a
                                >
                                </td>
                                <td> <a
                                    name=""
                                    id=""
                                    class="btn btn-dark"
                                    href="delete.php?menu_id=<?= $row['menu_id'] ?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                                </tr>
                                <?php } ?>
                        </tbody>
                    </table>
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
