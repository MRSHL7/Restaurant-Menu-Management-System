<?php
include "db.php";
if(isset($_GET["menu_id"])){
    $menu_id = $_GET["menu_id"];

    $sql = $conn -> prepare("Select * from menu where menu_id=?");
    $sql -> bind_param("i",$menu_id);
    $sql -> execute();
    
    $user = $sql -> get_result()-> fetch_assoc();

}    

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name = $_POST["dish_name"];
    $category = $_POST["category"];
    $food_type = $_POST["food_type"];
    $price = $_POST["price"];
    $avaiable_date = $_POST["available_date"];
    $description = $_POST["description"];

    $sql = $conn->prepare("update menu set dish_name=? , category=?, food_type=?, price=?, available_date=?, description=? where menu_id=?");
    $sql -> bind_param("sssdssi",$dish_name,$category,$food_type,$price,$avaiable_date,$description,$menu_id);

    if($sql->execute()){
        header("location:dashboard.php");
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
            <div class="container text-center fw-bold fst-italic p-3">
                <h2>Add Menu</h2>               
            </div>

            <div class="container col-6 rounded shadow p-5 fw-light fst-italic">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Dish Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="dish_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value = "<?php echo $user['dish_name']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="category"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder=""
                            value = "<?php echo $user['category']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="food_type"
                            id=""
                            placeholder=""
                            value = "<?php echo $user['food_type']?>"
                        />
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
                            value = "<?php echo $user['price']?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Available Date</label>
                        <input type="date" name="available_date" id="" value = "<?php echo $user['available_date']?>">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="" rows="3" value = "<?php echo $user['description']?>"></textarea>
                    </div>
                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        Update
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