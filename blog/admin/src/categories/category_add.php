<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] .'/blog/config/config.php');
require_once('../utils/functions.php');
checkUserAuthentication();
?>

<!DOCTYPE html>
<html>

<?php include_once('../utils/head.php'); ?>

<body>

    <?php include_once '../utils/header.php'; ?>

     <!-- Container -->
    <div class="container-fluid">
        <div class="row">
            <!--Sidebar Navigation-->
            <?php include_once '../utils/sidebar.php'; ?>

            <!--Content Area-->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add Category</h1>
                </div>
                <div>
                    <form method="POST" action="category_add.php">
                        <!--Name-->
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>

                        <!--Short Description-->
                        <div class="mb-3">
                            <label for="slug" class="form-label">Short Description</label>
                            <input type="text" class="form-control" id="slug" name="slug">
                        </div>

                        <!--Description-->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description">
                        </div>

                        <!--Add category button-->
                        <button type="submit" class="btn btn-dark" name="button-add">Add</button>

                        <!--Clear category button-->
                        <button onclick="clearAllText()" class="btn btn-dark" name="button-clear">Clear</button>
                    </form>

                    <?php

                    //TODO: validate category

                    //add category
                    if (isset($_POST['button-add'])) {
                        //connect to database
                        $connection = connectToDatabase();

                        //get fields
                        $name = $_POST['name'];
                        $slug = $_POST['slug'];
                        $description = $_POST['description'];

                        //execute query
                        $query = "INSERT INTO `categories` (`id`, `name`, `slug`, `description`) 
                            VALUES (NULL, '$name', '$slug', '$description')";
                        $result = mysqli_query($connection, $query);
                        
                        //TODO: validate results

                        //!!! important
                        $connection->close();

                        //give user info
                        echo "<script>alert('category added successfully.');</script>";

                        //redirect to categories
                        $location = ADMIN_URL . "/src/categories/categories.php";
                        echo '<script>window.location.href = "'.$location.'";</script>';
                    }
                    ?>

                </div>
            </main>
        </div>
    </div>

    <?php include_once '../utils/footer.php'; ?>
</body>

</html>
