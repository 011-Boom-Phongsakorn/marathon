<?php

class Controller {
    
    /**
     * Render a view file.
     *
     * @param string $view The view file path from within the 'views' folder.
     * @param array $data Data to extract into variables for the view.
     * @param string $layout The main layout file.
     */
    protected function render($view, $data = [], $layout = 'main') {
        extract($data);

        $viewPath = __DIR__ . '/../views/' . $view . '.php';

        if (file_exists($viewPath)) {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            $layoutPath = __DIR__ . '/../views/layouts/' . $layout . '.php';
            if(file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content; // Fallback if layout is not found
            }
        } else {
            // In a real app, you'd want a more robust error page
            die("View not found: " . $viewPath);
        }
    }
}
