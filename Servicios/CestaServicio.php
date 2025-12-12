<?php
declare(strict_types=1);

require_once __DIR__ . '/../ClasesBasicas/Cesta.php';
require_once __DIR__ . '/../Servicios/ProductoServicio.php';

class CestaService {
    private const SESSION_KEY = 'cesta_obj';

    public function getCesta(): Cesta {
        if (isset($_SESSION[self::SESSION_KEY])) {
            $data = $_SESSION[self::SESSION_KEY];
            if (is_string($data)) {
                // guardado como un string json
                $arr = json_decode($data, true);
                if (is_array($arr)) {
                    return Cesta::fromArray($arr);
                }
            } elseif (is_array($data)) {
                return Cesta::fromArray($data);
            }
        }
        return new Cesta();
    }

    public function guardar(Cesta $cesta): void {
        // Guardamos como JSON para evitar problemas de serialización entre entornos
        $_SESSION[self::SESSION_KEY] = json_encode($cesta->getItems() ?? []);
    }

    public function vaciar(): void {
        unset($_SESSION[self::SESSION_KEY]);
    }
}
