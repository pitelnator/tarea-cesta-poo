<?php
declare(strict_types=1);

class Producto {
    private string $cod;
    private string $nombre_corto;
    private float $pvp;

    public function __construct(string $cod, string $nombre_corto, float $pvp) {
        $this->cod = $cod;
        $this->nombre_corto = $nombre_corto;
        $this->pvp = $pvp;
    }

    public function getCod(): string { 
        return $this->cod; 
    }
    public function getNombreCorto(): string { 
        return $this->nombre_corto; 
    }
    public function getPvp(): float { 
        return $this->pvp; 
    }

    public static function fromArray(array $row): Producto {
        return new Producto(
            (string)($row['cod'] ?? ''),
            (string)($row['nombre_corto'] ?? ($row['nombre'] ?? '')),
            (float)($row['PVP'] ?? 0.0)
        );
    }
}
