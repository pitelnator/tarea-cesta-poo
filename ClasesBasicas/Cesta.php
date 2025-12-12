<?php
declare(strict_types=1);

require_once  __DIR__ . '/Producto.php';
require_once  __DIR__ . '/../Servicios/ProductoServicio.php';

class Cesta implements \JsonSerializable {
    
    // items es iun array asociativo cod => cantidad
    private array $items = [];

    public function add(string $cod): void {
        $cod = trim($cod);
        if ($cod === '') return;
        $this->items[$cod] = ($this->items[$cod] ?? 0) + 1;
    }

    public function remove(string $cod): void {
        if (isset($this->items[$cod])) {
            unset($this->items[$cod]);
        }
    }

    public function empty(): void {
        $this->items = [];
    }

    public function getItems(): array {
        return $this->items;
    }

    /**
     * Devuelve detalles listos para mostrarse: nombre, pvp, cantidad, subtotal
     * @param ProductoService $ps
     * @return array<int,array{cod:string,nombre_corto:string,pvp:float,cantidad:int,subtotal:float}>
     */
    public function getDetalles(ProductoServicio $ps): array {
        if (empty($this->items)) return [];

        $codigos = array_keys($this->items);
        $productos = $ps->getByCod($codigos); // devuelve array cod => Producto
        $detalles = [];
        foreach ($this->items as $cod => $cantidad) {
            $prod = $productos[$cod] ?? null;
            $nombre = $prod ? $prod->getNombreCorto() : $cod;
            $pvp = $prod ? $prod->getPvp() : 0.0;
            $subtotal = $pvp * $cantidad;
            $detalles[] = [
                'cod' => $cod,
                'nombre_corto' => $nombre,
                'pvp' => $pvp,
                'cantidad' => $cantidad,
                'subtotal' => $subtotal
            ];
        }
        return $detalles;
    }

    public function getTotal(ProductoServicio $ps): float {
        $total = 0.0;
        foreach ($this->getDetalles($ps) as $d) {
            $total += $d['subtotal'];
        }
        return $total;
    }

    // Para almacenar en sesión con json
    public function jsonSerialize(): mixed {
        return $this->items;
    }

    public static function fromArray(array $data): Cesta {
        $c = new Cesta();
        foreach ($data as $cod => $cantidad) {
            $c->items[(string)$cod] = (int)$cantidad;
        }
        return $c;
    }
}
