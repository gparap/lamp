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

            <?php
                //get category id
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($id === FALSE || $id < 1) {
                    http_response_code(400);
                    exit('Category id is invalid');
                }

                //connect to database
                $connection = connectToDatabase();

                //get category
                $query = "SELECT * FROM categories WHERE `id`='$id'";
                $results = mysqli_query($connection, $query);
                while($row = mysqli_fetch_assoc($results)) {
                    //get fields
                    $name = $row['name'];
                    $slug = $row['slug'];
                    $description = $row['description'];
                }
            ?>

            <!--Content Area-->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit Category</h1>
                </div>
                <div>
                    <form method="POST" action="category_edit.php?id=<?php echo $id?>">
                        <!--Name-->
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= $name; ?>">
                        </div>

                        <!--Short Description-->
                        <div class="mb-3">
                            <label for="slug" class="form-label">Short Description</label>
                            <input type="text" class="form-control" id="slug" name="slug" value="<?= $slug; ?>">
                        </div>

                        <!--Description-->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="<?= $description; ?>">
                        </div>

                        <!--Edit category button-->
                        <button type="submit" class="btn btn-dark" name="button-edit" style="width: 5rem;">Update</button>
                    </form>
                    <!--Clear category button TODO: fix for posts-->
                    <button onclick="clearAllText()" class="btn btn-dark my-1" name="button-clear" style="width: 5rem;">Clear</button>

                    <?php

                    //TODO: validate category

                    //edit category
                    if (isset($_POST['button-edit'])) {
                        //get category id TODO: refactor
                        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                        if ($id === FALSE || $id < 1) {
                            http_response_code(400);
                            exit('Category id is invalid');
                        }

                        //get input values
                        $name = $_POST['name'];
                        $slug = $_POST['slug'];
                        $description = $_POST['description'];
                        
                        //execute update query
                        $query = "UPDATE `categories` SET `name`='$name',`slug`='$slug',`description`='$description' WHERE id='$id'";
                        $results = mysqli_query($connection, $query);
                        
                        //TODO: validate results

                        //!!! important
                        $connection->close();

                        //redirect to categories
                        $location = ADMIN_URL . "/src/categories/categories.php";
                        echo '<script>window.location.href = "'.$location.'";</script>';
                        exit();
                    }
                    ?>

                </div>
            </main>
        </div>
    </div>

    <?php include_once '../utils/footer.php'; ?>
    <script>
        function clearAllText() {   //TODO: for posts
            document.getElementById('name').value = "";
            document.getElementById('slug').value = "";
            document.getElementById('description').value = "";
        }
    </script>
</body>

</html>
