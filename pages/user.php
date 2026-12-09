<h1>User</h1>
<?php
$user_list = array(
  1 => "Max",
  2 => "Tom",
  3 => "Ben",
);

$user = $router->get_params();
if ( !isset($user['id']) ) {
  echo '<p>No User found</p>';
  exit;
} 
  echo '<p>User '.$user_list[$user['id']].'</p>';
?>