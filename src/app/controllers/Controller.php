<?php

class Controller {

    protected function view($view, $data = []) {
        extract($data);

        // Base path to views
        $basePath = __DIR__ . "/../views/";

        // Include shared layout + page view
        require $basePath . "layouts/header.php";
        require $basePath . "$view.php";
        require $basePath . "layouts/footer.php";
    }
}
