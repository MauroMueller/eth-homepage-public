<?php
/**
 * Handles routing.
 * 
 * This file expects that the application has been set up with bootstrap.php,
 * then takes over for the routing. It checks if the requested url exists (this
 * can work independently of the file system) and if the user has permissions
 * to access it, then shows the correct page by way of including it. If
 * something goes wrong, it shows an error page.
 */
function handle_page($route) {
    $page = App::pages()->find($route);
    if (is_null($page)) handle_error(404);
    if (!App::authorization()->authorize_page($route)) handle_error(403);
    $page->initialize();
    $page->render();
    exit;
}

function handle_action($route) {
    $action = App::actions()->find($route);
    if (is_null($action)) handle_error(404);
    if (!App::authorization()->authorize_action($route)) handle_error(404);
    $action->execute();
    exit;
}

function handle_error($error_code) {
    http_response_code($error_code);
    $err_page = App::pages()->find_error($error_code);
    $err_page->initialize();
    $err_page->render();
    exit;
}

$request = substr(urldecode($_SERVER['REQUEST_URI']),
                  strlen(App::config()->base_url()));
[$route, $query] = array_pad(explode('?', $request, 2), 2, '');

$route = trim($route, '/');

if (!preg_match('~^[a-zA-Z0-9_/-]*$~', $route))
    handle_error(400);

if (preg_match('~(?:^|/)_~', $route))
    handle_error(404);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        handle_page($route);
        break;

    case 'POST':
        handle_action($route);
        break;

    default:
        handle_error(405);
}
?>
