<?php

declare(strict_types=1);

namespace core;

use PDO;
use PDOStatement;
use Throwable;

/**
 * NexaPHP Framework Core - Database Engine
 * ---
 * WARNING: DO NOT MODIFY THIS FILE.
 * Provides SQLite, MySQL, and PostgreSQL support with Query Builder.
 * ---
 */
class Database
{
    public readonly PDO $pdo;
    private string $table = '';
    private array $wheres = [];
    private array $params = [];
    private string $orderBy = '';
    private int $limit = 0;

    public function __construct(array $config)
    {
        $driver = $config['driver'] ?? 'sqlite';
        
        try {
            switch ($driver) {
                case 'mysql':
                    $dsn = sprintf("mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4", 
                        $config['host'] ?? 'localhost', 
                        $config['port'] ?? '3306', 
                        $config['dbname'] ?? ''
                    );
                    $options = [
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ];
                    if (defined('Pdo\\Mysql::ATTR_INIT_COMMAND')) {
                        $options[\Pdo\Mysql::ATTR_INIT_COMMAND] = "SET NAMES utf8mb4";
                    } else {
                        $options[1002] = "SET NAMES utf8mb4";
                    }

                    $this->pdo = new PDO($dsn, $config['user'] ?? 'root', $config['password'] ?? '', $options);
                    break;
                
                case 'pgsql':
                    $dsn = sprintf("pgsql:host=%s;port=%s;dbname=%s", 
                        $config['host'] ?? 'localhost', 
                        $config['port'] ?? '5432', 
                        $config['dbname'] ?? ''
                    );
                    $this->pdo = new PDO($dsn, $config['user'] ?? 'postgres', $config['password'] ?? '');
                    break;

                case 'sqlite':
                default:
                    $dbPath = $config['db_path'] ?? Application::$ROOT_DIR . '/storage/db/database.sqlite';
                    $dir = dirname($dbPath);
                    if (!is_dir($dir)) {
                        @mkdir($dir, 0775, true);
                    }
                    $this->pdo = new PDO("sqlite:$dbPath");
                    break;
            }
            
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch (Throwable $e) {
            Logger::error("Database Connection Failed ($driver): " . $e->getMessage());
            die("Database Error ($driver). Check logs for details.");
        }
    }

    /**
     * Query Builder: Start a query on a table
     */
    public function table(string $name): self
    {
        $this->table = $name;
        $this->wheres = [];
        $this->params = [];
        $this->orderBy = '';
        $this->limit = 0;
        return $this;
    }

    public function where(string $column, $value, string $operator = '='): self
    {
        $this->wheres[] = "$column $operator ?";
        $this->params[] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy = " ORDER BY $column $direction";
        return $this;
    }

    public function limit(int $count): self
    {
        $this->limit = $count;
        return $this;
    }

    public function get(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }
        $sql .= $this->orderBy;
        if ($this->limit > 0) {
            $sql .= " LIMIT {$this->limit}";
        }

        return $this->fetchAll($sql, $this->params);
    }

    public function first(): array|bool
    {
        $this->limit(1);
        $res = $this->get();
        return $res[0] ?? false;
    }

    public function find($id, string $primaryKey = 'id'): array|bool
    {
        return $this->where($primaryKey, $id)->first();
    }

    public function count(): int
    {
        $sql = "SELECT COUNT(*) as c FROM {$this->table}";
        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }
        $res = $this->fetchAll($sql, $this->params);
        return (int)($res[0]['c'] ?? 0);
    }

    public function insert(array $data): bool
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        
        $this->query($sql, array_values($data));
        return true;
    }

    public function update(array $data): bool
    {
        $set = implode(', ', array_map(fn($col) => "$col = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET $set";
        
        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }

        $this->query($sql, array_merge(array_values($data), $this->params));
        return true;
    }

    public function delete(): bool
    {
        $sql = "DELETE FROM {$this->table}";
        if (!empty($this->wheres)) {
            $sql .= " WHERE " . implode(' AND ', $this->wheres);
        }

        $this->query($sql, $this->params);
        return true;
    }

    /**
     * Raw Query execution
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (Throwable $e) {
            Logger::error("SQL Query Failed: " . $e->getMessage() . " | SQL: $sql");
            throw $e;
        }
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetchOne(string $sql, array $params = []): array|bool
    {
        return $this->query($sql, $params)->fetch();
    }

    public function applyMigrations(): void
    {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();

        $migrationsDir = Application::$ROOT_DIR . '/migrations';
        if (!is_dir($migrationsDir)) {
            echo "Migrations directory not found at: $migrationsDir" . PHP_EOL;
            return;
        }

        $files = scandir($migrationsDir);
        if ($files === false) {
            echo "Error reading migrations directory." . PHP_EOL;
            return;
        }

        // Only process .php files
        $phpFiles = array_filter($files, function ($file) {
            return $file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'php';
        });

        // Determine pending migrations
        $toApplyMigrations = array_values(array_diff($phpFiles, $appliedMigrations));

        if (empty($toApplyMigrations)) {
            echo "All migrations have already been applied. Nothing to migrate." . PHP_EOL;
            return;
        }

        echo "Found " . count($toApplyMigrations) . " pending migration(s):" . PHP_EOL;

        foreach ($toApplyMigrations as $migration) {
            echo "  -> Applying: $migration ... ";
            Logger::info("Applying migration: $migration");

            $filePath = $migrationsDir . '/' . $migration;
            $beforeClasses = get_declared_classes();
            require_once $filePath;
            $afterClasses = get_declared_classes();
            $newClasses = array_values(array_diff($afterClasses, $beforeClasses));

            $className = pathinfo($migration, PATHINFO_FILENAME);
            if (!class_exists($className)) {
                // If expected class doesn't match filename, try to find a newly declared class
                if (!empty($newClasses)) {
                    $className = end($newClasses);
                } else {
                    echo "FAILED!" . PHP_EOL;
                    $errorMsg = "Class '$className' not found in $migration.";
                    echo "     " . $errorMsg . PHP_EOL;
                    Logger::error($errorMsg);
                    throw new \Exception($errorMsg);
                }
            }

            try {
                $instance = new $className();
                $instance->up();
                $this->saveMigrations([$migration]);
                echo "DONE" . PHP_EOL;
                Logger::info("Applied migration: $migration");
            } catch (Throwable $e) {
                echo "FAILED!" . PHP_EOL;
                echo "     Error: " . $e->getMessage() . PHP_EOL;
                Logger::error("Migration failed ($migration): " . $e->getMessage());
                throw $e;
            }
        }

        echo "All pending migrations applied successfully." . PHP_EOL;
    }

    public function getMigrationStatus(): array
    {
        $this->createMigrationsTable();
        $applied = $this->query("SELECT migration, created_at FROM migrations ORDER BY id ASC")->fetchAll();
        $appliedMap = [];
        foreach ($applied as $row) {
            $appliedMap[$row['migration']] = $row['created_at'];
        }

        $migrationsDir = Application::$ROOT_DIR . '/migrations';
        $files = is_dir($migrationsDir) ? scandir($migrationsDir) : [];
        $status = [];

        foreach ($files as $file) {
            if ($file === '.' || $file === '..' || pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
                continue;
            }
            $isApplied = isset($appliedMap[$file]);
            $status[] = [
                'migration' => $file,
                'status' => $isApplied ? 'Applied' : 'Pending',
                'applied_at' => $isApplied ? $appliedMap[$file] : null,
            ];
        }

        return $status;
    }

    private function createMigrationsTable(): void
    {
        $driver = $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $pk = match ($driver) {
            'mysql' => "INT AUTO_INCREMENT PRIMARY KEY",
            'pgsql' => "SERIAL PRIMARY KEY",
            default => "INTEGER PRIMARY KEY AUTOINCREMENT"
        };

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS migrations (
            id $pk,
            migration VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }

    private function getAppliedMigrations(): array
    {
        return $this->query("SELECT migration FROM migrations")->fetchAll(PDO::FETCH_COLUMN);
    }

    private function saveMigrations(array $migrations): void
    {
        foreach ($migrations as $migration) {
            $this->query("INSERT INTO migrations (migration) VALUES (?)", [$migration]);
        }
    }

    public function lastInsertId(): string|false
    {
        return $this->pdo->lastInsertId();
    }

    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollBack(): bool
    {
        return $this->pdo->rollBack();
    }
}
