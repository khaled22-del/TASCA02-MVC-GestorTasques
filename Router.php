<?php
/**
 * Router personalitzat: guarda rutes (metode + patro) i les compara amb
 * la URI de cada peticio. Suporta segments dinamics tipus {id} i calcula
 * sol el basePath, per funcionar en qualsevol carpeta de localhost sense
 * tocar codi.
 *
 * Important: les rutes es comproven en l'ordre en que s'han registrat.
 * Per aixo a index.php les rutes fixes (com /tasques/create) es
 * registren SEMPRE abans que les dinamiques (com /tasques/{id}/edit),
 * tal com demana l'enunciat.
 */
class Router
{
    private array $rutes = [];
    private static ?string $basePathCache = null;

    public function get(string $patro, callable $accio): void
    {
        $this->afegir('GET', $patro, $accio);
    }

    public function post(string $patro, callable $accio): void
    {
        $this->afegir('POST', $patro, $accio);
    }

    private function afegir(string $metode, string $patro, callable $accio): void
    {
        $this->rutes[] = [
            'metode' => $metode,
            'patro' => $patro,
            'accio' => $accio,
        ];
    }

    // Calcula la carpeta on esta instal·lada l'aplicacio a partir de
    // SCRIPT_NAME, perque funcioni igual a l'arrel de localhost o dins
    // de qualsevol subcarpeta, sense haver de tocar cap ruta a ma.
    public static function basePath(): string
    {
        if (self::$basePathCache === null) {
            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
            $carpeta = str_replace('\\', '/', dirname($scriptName));
            self::$basePathCache = $carpeta === '/' ? '' : rtrim($carpeta, '/');
        }

        return self::$basePathCache;
    }

    // Construeix una URL absoluta (dins l'aplicacio) tenint en compte el basePath.
    // Fes-la servir sempre a les vistes i als redirects en lloc d'escriure "/tasques" a ma.
    public static function url(string $ruta): string
    {
        return self::basePath() . $ruta;
    }

    public function dispatch(): void
    {
        $metode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uriCompleta = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($uriCompleta, PHP_URL_PATH) ?? '/';

        $basePath = self::basePath();
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = '/' . trim($uri, '/');

        foreach ($this->rutes as $ruta) {
            if ($ruta['metode'] !== $metode) {
                continue;
            }

            $parametres = $this->compara($ruta['patro'], $uri);
            if ($parametres !== null) {
                call_user_func_array($ruta['accio'], $parametres);
                return;
            }
        }

        // Cap ruta ha fet match: 404.
        http_response_code(404);
        require __DIR__ . '/views/home/404.php';
    }

    // Compara un patro de ruta (que pot tenir segments {param}) amb la
    // URI real. Retorna els valors dels parametres si hi ha match, o
    // null si no hi ha match.
    private function compara(string $patro, string $uri): ?array
    {
        if ($patro === '/') {
            return $uri === '/' ? [] : null;
        }

        $segmentsPatro = explode('/', trim($patro, '/'));
        $segmentsUri = explode('/', trim($uri, '/'));

        if (count($segmentsPatro) !== count($segmentsUri)) {
            return null;
        }

        $parametres = [];
        foreach ($segmentsPatro as $i => $segment) {
            if (preg_match('/^\{(\w+)\}$/', $segment)) {
                // Segment dinamic (ex: {id}): accepta qualsevol valor no buit.
                if ($segmentsUri[$i] === '') {
                    return null;
                }
                $parametres[] = $segmentsUri[$i];
            } elseif ($segment !== $segmentsUri[$i]) {
                // Segment fix que no coincideix amb la URI real.
                return null;
            }
        }

        return $parametres;
    }
}
