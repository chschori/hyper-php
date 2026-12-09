<?php
// nur für entwicklungsserver nötig
$public_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (str_starts_with($public_path, '/public/') && is_file(__DIR__ . $public_path)) {
    return false;
}
// entfernen für production und über .htaccess regeln

$request_method = $_SERVER['REQUEST_METHOD'];
$request_parsed_url = parse_url($_SERVER['REQUEST_URI']) ?? '/';
$request_path = $request_parsed_url['path'];
$request_query = $request_parsed_url['query'] ?? '';

    $routes = array(
      '/' => 'pages/home.php',
      '/user' => 'pages/user.php',
      '/user/{user_id}' => 'pages/user.php',
      '/user/{user_id}/notes' => 'pages/note.php',
      );
    
    require "router.php";
    $router = new DynamicRouter();
    $router->set_error_page('pages/404.php');
    $router->set_route('/','pages/home.php');
    $router->set_route('/user','pages/user.php');
    $router->set_route('/user/{id}', 'pages/user.php');

    $active_page = $router->get_file_or_404($request_path);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/public/style.css" />
  <title>PHP Framework</title>
</head>
<body>
  <nav>
    <h1>PHP Framework</h1>
    <ul>
      <li><a href="/">[ / ]</a></li>
      <li><a href="/user">[ /user ]</a></li>
      <li><a href="/about">[ /about ]</a></li>
      <li><a href="/user/1">[ /user/1 ]</a></li>
      <li><a href="/user/2/notes">[ /user/2/notes ]</a></li>
      <li><a href="/user?user_id=3">[ /user?user_id=3 ]</a></li>
      <li><a href="/notes?user_id=4">[ /notes?user_id=4 ]</a></li>
    </ul>
  </nav>
  
  <main>
    <div>Method: <?=$request_method?> >> Path: <?=$request_path?> >> Query: <?=$request_query?></div>
    <?php
      include($active_page);
    ?>
  </main>
</body>
</html>