<?php
/** Lightweight mysqli compatibility layer backed by SQLite3. */
if (!class_exists('SQLite3')) {
    http_response_code(500);
    exit('PHP SQLite3 extension is not enabled on this host. Enable pdo_sqlite/sqlite3 in FadeHost.');
}
class SQLiteCompatResult {
    private array $rows = []; private int $position = 0;
    public function __construct(SQLite3Result $result) { while ($row = $result->fetchArray(SQLITE3_ASSOC)) $this->rows[] = $row; $result->finalize(); }
    public function fetch_assoc() { return $this->rows[$this->position++] ?? null; }
    public function num_rows(): int { return count($this->rows); }
}
class SQLiteCompatStatement {
    private SQLite3Stmt $stmt; private array $values = [];
    public function __construct(SQLite3Stmt $stmt) { $this->stmt = $stmt; }
    public function bind_param($types, &...$vars): bool { foreach ($vars as $i => &$v) $this->values[$i + 1] = &$v; return true; }
    public function execute() { foreach ($this->values as $i => &$v) $this->stmt->bindValue($i, $v, is_int($v) ? SQLITE3_INTEGER : (is_float($v) ? SQLITE3_FLOAT : SQLITE3_TEXT)); $r = $this->stmt->execute(); return $r instanceof SQLite3Result ? new SQLiteCompatResult($r) : $r; }
    public function close(): bool { $this->stmt->close(); return true; }
}
class SQLiteCompatConnection {
    public int $connect_errno = 0; public string $error = ''; public int $insert_id = 0; public int $affected_rows = 0;
    private SQLite3 $db;
    public function __construct(string $path) { try { $this->db = new SQLite3($path, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE); $this->db->busyTimeout(5000); $this->db->exec('PRAGMA journal_mode=WAL'); $this->db->exec('PRAGMA foreign_keys=ON'); } catch (Throwable $e) { $this->connect_errno = 1; $this->error = $e->getMessage(); } }
    public function set_charset($charset): bool { return true; }
    public function real_escape_string($value): string { return SQLite3::escapeString((string)$value); }
    private function sql(string $sql): string { $sql = preg_replace('/\bINSERT\s+IGNORE\s+INTO\b/i', 'INSERT OR IGNORE INTO', $sql); return $sql; }
    public function query(string $sql) { $r = @$this->db->query($this->sql($sql)); if ($r === false) { $this->error = $this->db->lastErrorMsg(); return false; } $this->error = ''; $this->insert_id = $this->db->lastInsertRowID(); $this->affected_rows = $this->db->changes(); return $r instanceof SQLite3Result ? new SQLiteCompatResult($r) : true; }
    public function prepare(string $sql) { $s = @$this->db->prepare($this->sql($sql)); if (!$s) { $this->error = $this->db->lastErrorMsg(); return false; } return new SQLiteCompatStatement($s); }
}
function mysqli_report($mode) {}
function mysqli_query($connection, $query) { return $connection->query($query); }
function mysqli_fetch_assoc($result) { return $result instanceof SQLiteCompatResult ? $result->fetch_assoc() : null; }
function mysqli_num_rows($result) { return $result instanceof SQLiteCompatResult ? $result->num_rows() : 0; }
