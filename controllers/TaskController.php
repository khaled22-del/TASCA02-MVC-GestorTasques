<?php
/**
 * Controlador de les tasques: gestiona el llistat i les 4 operacions CRUD.
 * No parla mai directament amb la base de dades: sempre a traves del
 * model Tasca.
 */
class TaskController
{
    private Tasca $model;

    public function __construct()
    {
        $this->model = new Tasca();
    }

    // GET /tasques
    public function index(): void
    {
        $tasques = $this->model->getAll();
        $total = count($tasques);
        $breadcrumbs = [
            ['label' => 'Tasques', 'url' => null],
        ];

        require __DIR__ . '/../views/tasques/index.php';
    }

    // GET /tasques/create
    public function create(): void
    {
        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $breadcrumbs = [
            ['label' => 'Tasques', 'url' => Router::url('/tasques')],
            ['label' => 'Nova Tasca', 'url' => null],
        ];

        require __DIR__ . '/../views/tasques/create.php';
    }

    // POST /tasques
    public function store(): void
    {
        $resultat = Validator::nom($_POST['nom'] ?? '');

        if (!$resultat['valid']) {
            $_SESSION['form_errors'] = ['nom' => $resultat['error']];
            $_SESSION['form_old'] = ['nom' => $resultat['valor']];
            FlashMessages::error($resultat['error']);
            $this->redirigeix('/tasques/create');
        }

        $this->model->create($resultat['valor']);
        FlashMessages::success('Tasca creada correctament.');
        $this->redirigeix('/tasques');
    }

    // GET /tasques/{id}/edit
    public function edit(string $id): void
    {
        $tasca = $this->tascaOMostra404($id);
        if ($tasca === null) {
            return;
        }

        $errors = $_SESSION['form_errors'] ?? [];
        $old = $_SESSION['form_old'] ?? [];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        $breadcrumbs = [
            ['label' => 'Tasques', 'url' => Router::url('/tasques')],
            ['label' => 'Editar Tasca', 'url' => null],
        ];

        require __DIR__ . '/../views/tasques/edit.php';
    }

    // POST /tasques/{id}
    public function update(string $id): void
    {
        $tasca = $this->tascaOMostra404($id);
        if ($tasca === null) {
            return;
        }

        $resultat = Validator::nom($_POST['nom'] ?? '');

        if (!$resultat['valid']) {
            $_SESSION['form_errors'] = ['nom' => $resultat['error']];
            $_SESSION['form_old'] = ['nom' => $resultat['valor']];
            FlashMessages::error($resultat['error']);
            $this->redirigeix('/tasques/' . $tasca['id'] . '/edit');
        }

        $this->model->update((int) $tasca['id'], $resultat['valor']);
        FlashMessages::success('Tasca actualitzada correctament.');
        $this->redirigeix('/tasques');
    }

    // POST /tasques/{id}/delete
    public function destroy(string $id): void
    {
        $tasca = $this->tascaOMostra404($id);
        if ($tasca === null) {
            return;
        }

        $this->model->delete((int) $tasca['id']);
        FlashMessages::success('Tasca eliminada correctament.');
        $this->redirigeix('/tasques');
    }

    // Valida l'id i busca la tasca. Si l'id no es valid o la tasca no
    // existeix, mostra la 404 ell mateix i retorna null.
    private function tascaOMostra404(string $id): ?array
    {
        $idValidat = Validator::id($id);

        if ($idValidat === null) {
            $this->mostra404();
            return null;
        }

        $tasca = $this->model->find($idValidat);

        if ($tasca === null) {
            $this->mostra404();
            return null;
        }

        return $tasca;
    }

    private function mostra404(): void
    {
        http_response_code(404);
        require __DIR__ . '/../views/home/404.php';
    }

    private function redirigeix(string $ruta): void
    {
        header('Location: ' . Router::url($ruta));
        exit;
    }
}
