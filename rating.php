<h2>Rate a House</h2>
<form method="POST">
  Property ID: <input name="property_id"><br>
  <label>Rating:</label>
  <div class="stars">
    <input type="radio" name="rating" value="1" id="star1"><label for="star1">★</label>
    <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
    <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
    <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
    <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
  </div>
  <button>Submit</button>
</form>

<?php
if ($_POST) {
  include("db.php");
  $pid = $_POST['property_id'];
  $rating = $_POST['rating'];
  mysqli_query($conn, "INSERT INTO ratings(property_id, stars) VALUES ($pid, $rating)");
  echo "✅ Thanks for rating!";
}
?>

<style>
.stars input[type=radio] { display: none; }
.stars label {
  font-size: 25px;
  color: gray;
  cursor: pointer;
}
.stars input:checked ~ label {
  color: gold;
}
</style>
