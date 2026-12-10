<?php
/**
 * Tota la logica de validacio de l'aplicacio, tant dels formularis com
 * dels parametres que arriben per la ruta (com l'id).
 */
class Validator
{
    private const NOM_MAX = 255;

    /**
     * Valida el camp "nom" d'una tasca: obligatori (despres de trim) i
     * com a maxim 255 caracters.
     *
     * @return array{valid: bool, valor: string, error: ?string}
     */
    public static function nom(?string $valor): array
    {
        $valor = trim((string) $valor);

        if ($valor === '') {
            return ['valid' => false, 'valor' => $valor, 'error' => 'El nom de la tasca es obligatori.'];
        }

        if (mb_strlen($valor) > self::NOM_MAX) {
            return ['valid' => false, 'valor' => $valor, 'error' => 'El nom no pot superar els ' . self::NOM_MAX . ' caracters.'];
        }

        return ['valid' => true, 'valor' => $valor, 'error' => null];
    }

    /**
     * Valida un identificador de tasca: ha de ser un enter positiu.
     * Si no ho es, retorna null i qui ho crida ha de mostrar la pagina 404.
     */
    public static function id(mixed $valor): ?int
    {
        $id = filter_var($valor, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            return null;
        }

        return $id;
    }
}
