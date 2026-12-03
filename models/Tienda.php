<?php
/**
 * Modelo Tienda
 * Contiene toda la lógica de acceso a datos de la tabla `tiendas`.
 */
class Tienda
{
    private PDO $db;
    private string $tabla = 'tiendas';

    // Propiedades de la entidad
    private string $id_tienda        = '';
    private string $nombre_tienda    = '';
    private string $direccion_tienda = '';
    private string $ciudad           = '';
    private string $estado           = '';
    private string $cod_postal       = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Asignación y validación ---------- */

    /**
     * Carga los datos recibidos (ej. $_POST) en las propiedades privadas.
     */
    private function setDatos(array $datos): void
    {
        $this->id_tienda        = trim($datos['id_tienda'] ?? '');
        $this->nombre_tienda    = trim($datos['nombre_tienda'] ?? '');
        $this->direccion_tienda = trim($datos['direccion_tienda'] ?? '');
        $this->ciudad           = trim($datos['ciudad'] ?? '');
        $this->estado           = strtoupper(trim($datos['estado'] ?? ''));
        $this->cod_postal       = trim($datos['cod_postal'] ?? '');
    }

    /**
     * Valida los datos. Devuelve un arreglo con los errores encontrados.
     */
    public function validar(array $datos, bool $esNuevo = true): array
    {
        $this->setDatos($datos);
        $errores = [];

        if ($esNuevo) {
            if ($this->id_tienda === '') {
                $errores[] = 'El ID de la tienda es obligatorio.';
            } elseif (strlen($this->id_tienda) > 4) {
                $errores[] = 'El ID de la tienda debe tener máximo 4 caracteres.';
            } elseif ($this->getById($this->id_tienda)) {
                $errores[] = 'Ya existe una tienda con ese ID.';
            }
        }
        if ($this->nombre_tienda === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (mb_strlen($this->nombre_tienda) > 40) {
            $errores[] = 'El nombre de la tienda debe tener máximo 40 caracteres.';
        }
        if (mb_strlen($this->direccion_tienda) > 40) {
            $errores[] = 'La dirección debe tener máximo 40 caracteres.';
        }
        if (mb_strlen($this->ciudad) > 20) {
            $errores[] = 'La ciudad debe tener máximo 20 caracteres.';
        }
        if ($this->estado !== '' && strlen($this->estado) !== 2) {
            $errores[] = 'El estado debe tener exactamente 2 letras (ej. CA).';
        }
        if ($this->cod_postal !== '' && !preg_match('/^\d{5}$/', $this->cod_postal)) {
            $errores[] = 'El código postal debe tener 5 dígitos.';
        }
        return $errores;
    }

    /* ---------- CRUD ---------- */

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} ORDER BY nombre_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        $sql = "INSERT INTO {$this->tabla}
                    (id_tienda, nombre_tienda, direccion_tienda, ciudad, estado, cod_postal)
                VALUES (:id, :nombre, :direccion, :ciudad, :estado, :cp)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'        => $this->id_tienda,
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->nullSiVacio($this->direccion_tienda),
            ':ciudad'    => $this->nullSiVacio($this->ciudad),
            ':estado'    => $this->nullSiVacio($this->estado),
            ':cp'        => $this->nullSiVacio($this->cod_postal),
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->setDatos($datos);
        $sql = "UPDATE {$this->tabla} SET
                    nombre_tienda    = :nombre,
                    direccion_tienda = :direccion,
                    ciudad           = :ciudad,
                    estado           = :estado,
                    cod_postal       = :cp
                WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'    => $this->nombre_tienda,
            ':direccion' => $this->nullSiVacio($this->direccion_tienda),
            ':ciudad'    => $this->nullSiVacio($this->ciudad),
            ':estado'    => $this->nullSiVacio($this->estado),
            ':cp'        => $this->nullSiVacio($this->cod_postal),
            ':id'        => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla}");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function nullSiVacio(string $valor): ?string
    {
        return $valor === '' ? null : $valor;
    }
}
