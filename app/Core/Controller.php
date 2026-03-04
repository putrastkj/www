<?php

namespace App\Core;

class Controller
{
    protected function view($view, $data = [], $layout = 'main')
    {
        extract($data);
        $viewFile = "../views/{$view}.php";
        if (file_exists($viewFile)) {
            // Start output buffering to capture the view content
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Render the layout
            $layoutFile = "../views/layouts/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
            } else {
                echo $content; // Fallback if layout not found
            }
        } else {
            die("View {$view} not found.");
        }
    }

    protected function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($path)
    {
        header("Location: " . BASE_URL . $path);
        exit;
    }
}
