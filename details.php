

<?php 

	include('config/db_connect.php');

	if(isset($_POST['delete'])){

		$id_to_delete = mysqli_real_escape_string($conn, $_POST['id_to_delete']);

		$sql = "DELETE FROM haircuts WHERE id = $id_to_delete";

		if(mysqli_query($conn, $sql)){

			header('Location: index.php');

		} else {
			echo 'query error: '. mysqli_error($conn);
		}

	}

	// check GET request id param
	if(isset($_GET['id'])){
		 
		// escape sql chars
		$id = mysqli_real_escape_string($conn, $_GET['id']);

		// make sql

		$sql = "SELECT * FROM haircuts  WHERE id = $id";

		// get the query result	  
		$result = mysqli_query($conn, $sql);

		//fetch result in array format
		$haircut = mysqli_fetch_assoc($result);
  
		//mysqli_free_result($result);
		// mysqli_close($conn);

		//print_r($haircut);

	}

?>



<!DOCTYPE html>
<html>


	<?php include('Templates/header.php'); ?>

 
	<div class="container center maroon-text">
		<?php if($haircut): ?>
			<h4><?php echo $haircut['title'] ; ?></h4>
			<p>Created by <?php echo $haircut['email']; ?></p>
			<p><?php echo date($haircut['created_at']); ?></p>
			<h5>Ingredients:</h5> 
			<p><?php echo $haircut['ingredients']; ?></p>

<!-- DELETE FORM -->

			<form action="details.php" method="POST">
				<input type="hidden" name="id_to_delete" value="<?php echo $haircut['id']; ?>">
				<input type="submit" name="delete" value="Delete" class="btn brand z-depth-0">
			</form>


		<?php else: ?>

			<h5>No such haircut exists.</h5>
		<?php endif ?>
	</div> 


	<div class="center" style="margin-top: 20px;">
    <a href="index.php" class="btn brand z-depth-0">← Back to Home</a>
</div>

	<?php include('Templates/footer.php'); ?>



</html>  