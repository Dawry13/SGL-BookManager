<?php
/**
 * Modelo Titulo (Libro)
 * Contiene toda la lógica de acceso a datos de la tabla `titulos`
 * y la consulta de editoriales (tabla `publicadores`).
 */
class Titulo
{
    private PDO $db;
    private string $tabla = 'titulos';

    // Tipos de libro permitidos
    public const TIPOS = ['business', 'mod_cook', 'trad_cook', 'popular_comp', 'psychology', 'UNDECIDED'];

    // Propiedades de la entidad
    private string  $id_titulo    = '';
    private string  $titulo       = '';
    private string  $tipo         = '';
    private ?string $id_pub       = null;
    private ?float  $precio       = null;
    private ?float  $avance       = null;
    private ?int    $total_ventas = null;
    private ?string $notas        = null;
    private string  $fecha_pub    = '';
    private int     $contrato     = 0;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* ---------- Asignación y validación ---------- */

    private function setDatos(array $datos): void
    {
        $this->id_titulo    = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo       = trim($datos['titulo'] ?? '');
        $this->tipo         = trim($datos['tipo'] ?? '');
        $this->id_pub       = ($datos['id_pub'] ?? '') !== '' ? trim($datos['id_pub']) : null;
        $this->precio       = ($datos['precio'] ?? '') !== '' ? (float) $datos['precio'] : null;
        $this->avance       = ($datos['avance'] ?? '') !== '' ? (float) $datos['avance'] : null;
        $this->total_ventas = ($datos['total_ventas'] ?? '') !== '' ? (int) $datos['total_ventas'] : null;
        $this->notas        = trim($datos['notas'] ?? '') !== '' ? trim($datos['notas']) : null;
        $this->fecha_pub    = trim($datos['fecha_pub'] ?? '');
        $this->contrato     = !empty($datos['contrato']) ? 1 : 0;
    }

    public function validar(array $datos, bool $esNuevo = true): array
    {
        $this->setDatos($datos);
        $errores = [];

        if ($esNuevo) {
            if ($this->id_titulo === '') {
                $errores[] = 'El ID del título es obligatorio.';
            } elseif (!preg_match('/^[A-Z]{2}\d{4}$/', $this->id_titulo)) {
                $errores[] = 'El ID del título debe tener el formato 2 letras + 4 dígitos (ej. BU1032).';
            } elseif ($this->getById($this->id_titulo)) {
                $errores[] = 'Ya existe un título con ese ID.';
            }
        }
        if ($this->titulo === '') {
            $errores[] = 'El título no puede estar vacío.';
        } elseif (mb_strlen($this->titulo) > 80) {
            $errores[] = 'El título debe tener máximo 80 caracteres.';
        }
        if (!in_array($this->tipo, self::TIPOS, true)) {
            $errores[] = 'Seleccione un tipo válido.';
        }
        if ($this->id_pub !== null && !$this->existePublicador($this->id_pub)) {
            $errores[] = 'La editorial seleccionada no existe.';
        }
        if (($datos['precio'] ?? '') !== '' && !is_numeric($datos['precio'])) {
            $errores[] = 'El precio debe ser un número.';
        } elseif ($this->precio !== null && $this->precio < 0) {
            $errores[] = 'El precio no puede ser negativo.';
        }
        if (($datos['avance'] ?? '') !== '' && !is_numeric($datos['avance'])) {
            $errores[] = 'El avance debe ser un número.';
        } elseif ($this->avance !== null && $this->avance < 0) {
            $errores[] = 'El avance no puede ser negativo.';
        }
        if ($this->total_ventas !== null && $this->total_ventas < 0) {
            $errores[] = 'El total de ventas no puede ser negativo.';
        }
        if ($this->notas !== null && mb_strlen($this->notas) > 200) {
            $errores[] = 'Las notas deben tener máximo 200 caracteres.';
        }
        if ($this->fecha_pub === '' || !strtotime($this->fecha_pub)) {
            $errores[] = 'La fecha de publicación es obligatoria y debe ser válida.';
        }
        return $errores;
    }

    /* ---------- CRUD ---------- */

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                WHERE t.id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->setDatos($datos);
        $sql = "INSERT INTO {$this->tabla}
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES (:id, :titulo, :tipo, :id_pub, :precio, :avance, :ventas, :notas, :fecha, :contrato)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros() + [':id' => $this->id_titulo]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->setDatos($datos);
        $sql = "UPDATE {$this->tabla} SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha,
                    contrato     = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->parametros() + [':id' => $id]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla}");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /* ---------- Editoriales (publicadores) ---------- */

    /**
     * Devuelve todas las editoriales para llenar el <select> de id_pub.
     */
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM publicadores WHERE id_pub = :id");
        $stmt->execute([':id' => $idPub]);
        return (bool) $stmt->fetchColumn();
    }

    private function parametros(): array
    {
        return [
            ':titulo'   => $this->titulo,
            ':tipo'     => $this->tipo,
            ':id_pub'   => $this->id_pub,
            ':precio'   => $this->precio,
            ':avance'   => $this->avance,
            ':ventas'   => $this->total_ventas,
            ':notas'    => $this->notas,
            ':fecha'    => date('Y-m-d H:i:s', strtotime($this->fecha_pub)),
            ':contrato' => $this->contrato,
        ];
    }
}
