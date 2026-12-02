<?php
/** Base Controller — simple view renderer. */
abstract class Controller
{
    /** Render an app view with a layout. */
    protected function view(string $viewPath, array $data = [], string $title = 'Car Marketplace'): void
    {
        extract($data);
        $title = $title;
        require __DIR__ . '/../app/views/layouts/header.php';
        require __DIR__ . '/../app/views/' . $viewPath . '.php';
        require __DIR__ . '/../app/views/layouts/footer.php';
    }
}