<?php
declare(strict_types=1);

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/../ClasesBasicas/Producto.php';

class ProductoServicio {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo ?? DB::getConnection();
    }

    /**
     * @return Producto[]
     */
    public function getAll(): array {
        $sql = "SELECT cod, nombre_corto, PVP FROM producto ORDER BY nombre";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $list = [];
        foreach ($rows as $r) {
            $list[] = Producto::fromArray($r);
        }
        return $list;
    }

    /**
     * Devuelve un array asociativo cod => Producto
     * @param string[] $codigos
     * @return array<string,Producto>
     */
    public function getByCod(array $codigos): array {
        if (empty($codigos)) return [];

        // se cream placeholders por seguridad
        $placeholders = implode(',', array_fill(0, count($codigos), '?'));
        $sql = "SELECT cod, nombre_corto, PVP FROM producto WHERE cod IN ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($codigos);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $map = [];
        foreach ($rows as $r) {
            $p = Producto::fromArray($r);
            $map[$p->getCod()] = $p;
        }
        return $map;
    }

    public function getOne(string $cod): ?Producto {
        $sql = "SELECT cod, nombre_corto, PVP FROM producto WHERE cod = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$cod]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return Producto::fromArray($row);
    }
}
