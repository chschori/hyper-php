<?php

class Router {
  private array $routes = [];
  private string $error_page = '404.php';

  public function set_error_page(string $file) : void {
    $this->error_page = $file;
  }

  public function set_route(string $route, string $file): void {
    $this->routes[$route] = $file;
  }

  public function get_file_or_404(string $request): string {
    $request = rtrim($request,'/') ?: '/';
    if (array_key_exists($request,$this->routes)) return $this->routes[$request];
    http_response_code(404);
    return $this->error_page;
  }
}

class DynamicRouter {
  private array $routes = [];
  private array $params = [];
  private string $error_page = '404.php';
 
  public function set_error_page(string $file) : void {
    $this->error_page = $file;
  }

  public function set_route(string $route, string $file): void {
    $this->routes[$route] = $file;
  }

  public function get_file_or_404(string $request): string {
    $request = rtrim($request,'/') ?: '/';

    foreach($this->routes as $route => $file) {
      if ( $this->compare_path($request, $route) ) {
        return $file;
      }
    }

    http_response_code(404);
    return $this->error_page;
  }

  public function get_params(): array {
    return $this->params;
  }

  private function compare_path(string $request, string $route): bool {
    $request_parts = explode('/',trim($request,'/'));
    $route_parts = explode('/',trim($route,'/'));
    $found_params = [];

    if ( count($request_parts) != count($route_parts)) {
      return false;
    }

    foreach ( $request_parts as $i => $part) {
      
      if ( $this->is_var($route_parts[$i]) ) {
        $key = $this->get_key($route_parts[$i]);
        $found_params[$key] = $part;
        continue;
      }

      if ( $part != $route_parts[$i] ) return false;

    }
    $this->params = $found_params;
    return true;
  }

  private function is_var(string $part): bool {
    if ( str_starts_with($part,'{') && str_ends_with($part,'}') ) {
      return true;
    }
    return false;
  }

  private function get_key(string $part): string {
    $key = trim($part,'{}');
    return $key;
  }
}
?>