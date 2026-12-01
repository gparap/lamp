<?php require_once('../../config/config.php'); ?>
<!DOCTYPE html>
<!--
https://mit-license.org
Copyright © 2026 gparap
-->
<html data-bs-theme="light" lang="en">

<?php require_once INCLUDES_PATH . 'head.php'; ?>

<?php
require_once UTILS_PATH . 'functions.php';
$connection = get_db_connection();

//get product details
$product_id = NULL;
$query_prod = NULL;
$query_prod_res = NULL;
if (isset($_GET['pid'])) {
    //sanitize id
    $product_id = $_GET['pid'];
    $product_id = filter_input(INPUT_GET, 'pid', FILTER_SANITIZE_NUMBER_INT);
    //get product
    $query_prod = "SELECT * FROM `products` WHERE id='$product_id'";
    $query_prod_res = mysqli_query($connection, $query_prod);
}
?>

<body>
	<!-- Navigation -->
	<?php require_once INCLUDES_PATH . 'navigation.php'; ?>	

	<!-- Products details section -->
	<section>
		<div class="container py-5">
			<article class="row align-items-start g-4">
			<?php
			//display product details TODO: the rest of the fields
            while ($row = mysqli_fetch_assoc($query_prod_res)) {
                echo render_product_details_main($row);
            }
            ?>		
			</article>
		</div>
	</section>

	<!-- Newsletter -->
	<?php require_once INCLUDES_PATH . 'newsletter.php'; ?>

	<!-- Footer -->
	<?php require_once INCLUDES_PATH . 'footer.php'; ?>
	
	<!-- Scripts -->
	<?php require_once INCLUDES_PATH . 'scripts.php'; ?>
</body>

</html>