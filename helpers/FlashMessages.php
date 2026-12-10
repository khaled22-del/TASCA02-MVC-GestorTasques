<?php
/**
 * Missatges flash: es guarden a la sessio i es mostren un sol cop (la
 * primera vegada que es demanen, s'esborren). Pensat per donar feedback
 * despres d'un redirect (crear/editar/eliminar tasca, errors de validacio...).
 */
class FlashMessages
{
    private const TIPUS_VALIDS = ['success', 'error', 'warning', 'info'];

    public static function set(string $tipus, string $missatge): void
    {
        if (!in_array($tipus, self::TIPUS_VALIDS, true)) {
            $tipus = 'info';
        }

        $_SESSION['flash'][$tipus][] = $missatge;
    }

    public static function success(string $missatge): void
    {
        self::set('success', $missatge);
    }

    public static function error(string $missatge): void
    {
        self::set('error', $missatge);
    }

    public static function warning(string $missatge): void
    {
        self::set('warning', $missatge);
    }

    public static function info(string $missatge): void
    {
        self::set('info', $missatge);
    }

    // Retorna tots els missatges pendents agrupats per tipus i els buida
    // de la sessio (per aixo nomes es veuen un cop, al seguent carregament).
    public static function tots(): array
    {
        $missatges = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $missatges;
    }

    // Classe CSS de Bootstrap que correspon a cada tipus de missatge.
    public static function classeBootstrap(string $tipus): string
    {
        return match ($tipus) {
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info',
            default => 'alert-secondary',
        };
    }

    // Icona de Bootstrap Icons que acompanya cada tipus de missatge.
    public static function iconaBootstrap(string $tipus): string
    {
        return match ($tipus) {
            'success' => 'bi-check-circle-fill',
            'error' => 'bi-x-circle-fill',
            'warning' => 'bi-exclamation-triangle-fill',
            'info' => 'bi-info-circle-fill',
            default => 'bi-chat-dots-fill',
        };
    }
}
