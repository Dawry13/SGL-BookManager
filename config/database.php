<?php
class Database
{
    private string $host     = 'localhost';
    private string $dbname   = 'dblibreria';
    private string $user     = 'root';
    private string $password = 'Dawry1330';
    private string $charset  = 'utf8mb4';

    private ?PDO $conexion = null;

    /**
     * Devuelve una instancia de PDO (la crea solo una vez).
     */
    public function getConnection(): PDO
    {
        if ($this->conexion === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->conexion = new PDO($dsn, $this->user, $this->password, $opciones);
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:2rem;color:#b02a37">'
                    . '<h3>Error de conexión a la base de datos</h3>'
                    . '<p>' . htmlspecialchars($e->getMessage()) . '</p></div>');
            }
        }
        return $this->conexion;
    }
}
