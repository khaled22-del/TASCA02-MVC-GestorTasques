<?php
/**
 * Controlador de la pagina principal.
 */
class HomeController
{
    public function index(): void
    {
        $breadcrumbs = [];
        require __DIR__ . '/../views/home/index.php';
    }
}
