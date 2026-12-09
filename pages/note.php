<h1>Notes</h1>

<?php
if (!isset($params['user_id'])) {
  echo '<p>No User found</p>';
  exit;
}
?>

<p>Notes von User <?=$params['user_id']?></p>