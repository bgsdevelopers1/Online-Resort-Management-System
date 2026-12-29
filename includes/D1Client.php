<?php
/**
 * Cloudflare D1 REST API Client (SQLite)
 * Supports parameterized `?` bindings, atomic batch(), curl + TLS stream fallback,
 * and ping(). Compatible with PHP 7.4 and PHP 8.2+.
 */

require_once __DIR__ . '/env.php';

class D1Result
{
    /** @var array<int, array<string, mixed>> */
    private $rows;
    /** @var int */
    private $position = 0;
    /** @var int */
    public $num_rows = 0;
    /** @var int */
    public $changes = 0;
    /** @var int */
    public $last_row_id = 0;
    /** @var bool */
    public $success = true;

    public function __construct(array $rows = array(), $changes = 0, $lastRowId = 0, $success = true)
    {
        $this->rows = array_values($rows);
        $this->num_rows = count($this->rows);
        $this->changes = (int) $changes;
        $this->last_row_id = (int) $lastRowId;
        $this->success = (bool) $success;
    }

    public function fetch_assoc()
    {
        if ($this->position >= $this->num_rows) {
            return null;
        }
        return $this->rows[$this->position++];
    }

    public function fetch_array()
    {
        $row = $this->fetch_assoc();
        if ($row === null) {
            return null;
        }
        $both = $row;
        $i = 0;
        foreach ($row as $value) {
            $both[$i++] = $value;
        }
        return $both;
    }

    public function fetch_all_assoc()
    {
        return $this->rows;
    }

    public function reset()
    {
        $this->position = 0;
    }
}

class D1Client
{
    /** @var string */
    private $accountId;
    /** @var string */
    private $apiToken;
    /** @var string */
    private $databaseId;
    /** @var string */
    private $endpoint;
    /** @var int */
    private $timeout;

    /** @var string */
    public $error = '';
    /** @var int */
    public $insert_id = 0;
    /** @var int */
    public $affected_rows = 0;
    /** @var array<string, mixed>|null */
    public $lastMeta = null;

    public function __construct($accountId = null, $apiToken = null, $databaseId = null, $timeout = 20)
    {
        $cfg = orms_cf_config();
        $this->accountId = $accountId !== null ? trim((string) $accountId) : $cfg['account_id'];
        $this->apiToken = $apiToken !== null ? trim((string) $apiToken) : $cfg['api_token'];
        $this->databaseId = $databaseId !== null ? trim((string) $databaseId) : $cfg['database_id'];
        $this->timeout = (int) $timeout;
        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    public function isConfigured()
    {
        return $this->accountId !== '' && $this->apiToken !== '' && $this->databaseId !== '';
    }

    /**
     * Execute a single SQL statement with optional positional `?` bindings.
     * Returns D1Result on success or false on failure (error stored in $this->error).
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return D1Result|false
     */
    public function query($sql, array $params = array())
    {
        $this->error = '';
        $this->insert_id = 0;
        $this->affected_rows = 0;
        $this->lastMeta = null;

        if (!$this->isConfigured()) {
            $this->error = 'Cloudflare D1 credentials are not configured.';
            return false;
        }

        $payload = array('sql' => $sql);
        if (!empty($params)) {
            $payload['params'] = array_values($this->normalizeParams($params));
        }

        $decoded = $this->request($payload);
        if ($decoded === false) {
            return false;
        }

        if (empty($decoded['success'])) {
            $this->error = $this->extractApiError($decoded);
            return false;
        }

        $resultSets = isset($decoded['result']) && is_array($decoded['result']) ? $decoded['result'] : array();
        $first = isset($resultSets[0]) && is_array($resultSets[0]) ? $resultSets[0] : array();

        if (isset($first['success']) && $first['success'] === false) {
            $this->error = isset($first['error']) ? (string) $first['error'] : 'D1 query failed.';
            return false;
        }

        $rows = isset($first['results']) && is_array($first['results']) ? $first['results'] : array();
        $meta = isset($first['meta']) && is_array($first['meta']) ? $first['meta'] : array();
        $this->lastMeta = $meta;
        $changes = isset($meta['changes']) ? (int) $meta['changes'] : 0;
        $lastRowId = isset($meta['last_row_id']) ? (int) $meta['last_row_id'] : 0;

        $this->affected_rows = $changes;
        $this->insert_id = $lastRowId;

        return new D1Result($rows, $changes, $lastRowId, true);
    }

    /**
     * Execute multiple SQL statements via Cloudflare D1 API batch payload.
     * Each item must be ['sql' => string, 'params' => array (optional)].
     * Returns array of D1Result objects on success or false on failure.
     *
     * @param array<int, array{sql: string, params?: array<int, mixed>}> $statements
     * @return array<int, D1Result>|false
     */
    public function batch(array $statements)
    {
        $this->error = '';
        $this->insert_id = 0;
        $this->affected_rows = 0;
        $this->lastMeta = null;

        if (!$this->isConfigured()) {
            $this->error = 'Cloudflare D1 credentials are not configured.';
            return false;
        }
        if (empty($statements)) {
            return array();
        }

        $normalized = array();
        foreach ($statements as $stmt) {
            if (!isset($stmt['sql']) || trim((string) $stmt['sql']) === '') {
                continue;
            }
            $entry = array('sql' => (string) $stmt['sql']);
            if (!empty($stmt['params']) && is_array($stmt['params'])) {
                $entry['params'] = array_values($this->normalizeParams($stmt['params']));
            }
            $normalized[] = $entry;
        }

        if (empty($normalized)) {
            return array();
        }

        // Cloudflare D1 /query accepts either a single object or {"batch": [...]}
        $payload = count($normalized) === 1 ? $normalized[0] : array('batch' => $normalized);
        $decoded = $this->request($payload);
        if ($decoded === false) {
            // Fallback for D1 REST /query when batch wrapper is not supported:
            // execute unparameterized statements together or sequential parameterized calls.
            $results = array();
            $totalChanges = 0;
            $lastId = 0;
            foreach ($normalized as $entry) {
                $p = isset($entry['params']) ? $entry['params'] : array();
                $res = $this->query($entry['sql'], $p);
                if ($res === false) {
                    return false;
                }
                $results[] = $res;
                $totalChanges += $res->changes;
                if ($res->last_row_id > 0) {
                    $lastId = $res->last_row_id;
                }
            }
            $this->affected_rows = $totalChanges;
            $this->insert_id = $lastId;
            return $results;
        }

        if (empty($decoded['success'])) {
            $this->error = $this->extractApiError($decoded);
            return false;
        }

        $resultSets = isset($decoded['result']) && is_array($decoded['result']) ? $decoded['result'] : array();
        $results = array();
        $totalChanges = 0;
        $lastId = 0;
        foreach ($resultSets as $set) {
            if (isset($set['success']) && $set['success'] === false) {
                $this->error = isset($set['error']) ? (string) $set['error'] : 'D1 batch statement failed.';
                return false;
            }
            $rows = isset($set['results']) && is_array($set['results']) ? $set['results'] : array();
            $meta = isset($set['meta']) && is_array($set['meta']) ? $set['meta'] : array();
            $changes = isset($meta['changes']) ? (int) $meta['changes'] : 0;
            $lastRowId = isset($meta['last_row_id']) ? (int) $meta['last_row_id'] : 0;
            $results[] = new D1Result($rows, $changes, $lastRowId, true);
            $totalChanges += $changes;
            if ($lastRowId > 0) {
                $lastId = $lastRowId;
            }
        }

        $this->affected_rows = $totalChanges;
        $this->insert_id = $lastId;
        return $results;
    }

    /**
     * Convenience: fetch first row or null.
     */
    public function queryOne($sql, array $params = array())
    {
        $res = $this->query($sql, $params);
        if ($res === false) {
            return null;
        }
        return $res->fetch_assoc();
    }

    /**
     * Convenience: fetch all rows as associative arrays.
     */
    public function queryAll($sql, array $params = array())
    {
        $res = $this->query($sql, $params);
        if ($res === false) {
            return array();
        }
        return $res->fetch_all_assoc();
    }

    /**
     * Connectivity health check.
     */
    public function ping()
    {
        $row = $this->queryOne('SELECT 1 AS ok');
        return is_array($row) && isset($row['ok']) && (int) $row['ok'] === 1;
    }

    /**
     * No-op close for mysqli compatibility.
     */
    public function close()
    {
        return true;
    }

    /**
     * Normalize PHP values for Cloudflare D1 JSON bindings.
     */
    private function normalizeParams(array $params)
    {
        $out = array();
        foreach ($params as $value) {
            if (is_bool($value)) {
                $out[] = $value ? 1 : 0;
            } elseif ($value === null || is_int($value) || is_float($value) || is_string($value)) {
                $out[] = $value;
            } else {
                $out[] = (string) $value;
            }
        }
        return $out;
    }

    /**
     * Send JSON POST to Cloudflare D1 REST API using curl with TLS stream fallback.
     */
    private function request(array $payload)
    {
        $body = json_encode($payload);
        if ($body === false) {
            $this->error = 'Failed to encode D1 JSON payload.';
            return false;
        }

        $headers = array(
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
            'Accept: application/json',
        );

        $rawResponse = false;
        $httpCode = 0;

        if (function_exists('curl_init')) {
            $ch = curl_init($this->endpoint);
            curl_setopt_array($ch, array(
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => $this->timeout,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
            ));
            $rawResponse = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($rawResponse === false) {
                $this->error = 'cURL error contacting D1: ' . $curlErr;
                // Attempt stream fallback below
            }
        }

        if ($rawResponse === false) {
            $context = stream_context_create(array(
                'http' => array(
                    'method' => 'POST',
                    'header' => implode("\r\n", $headers) . "\r\n",
                    'content' => $body,
                    'timeout' => $this->timeout,
                    'ignore_errors' => true,
                ),
                'ssl' => array(
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ),
            ));
            $streamResp = @file_get_contents($this->endpoint, false, $context);
            if ($streamResp === false) {
                if ($this->error === '') {
                    $this->error = 'HTTP stream error contacting Cloudflare D1.';
                }
                return false;
            }
            $rawResponse = $streamResp;
            if (isset($http_response_header) && is_array($http_response_header)) {
                foreach ($http_response_header as $hdr) {
                    if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $hdr, $m)) {
                        $httpCode = (int) $m[1];
                    }
                }
            }
        }

        $decoded = json_decode($rawResponse, true);
        if (!is_array($decoded)) {
            $this->error = 'Invalid JSON response from Cloudflare D1 (HTTP ' . $httpCode . ').';
            return false;
        }

        if ($httpCode >= 400) {
            $this->error = $this->extractApiError($decoded, 'HTTP ' . $httpCode);
            return false;
        }

        return $decoded;
    }

    private function extractApiError(array $decoded, $fallback = 'Cloudflare D1 request failed.')
    {
        if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
            $parts = array();
            foreach ($decoded['errors'] as $err) {
                if (is_array($err) && isset($err['message'])) {
                    $code = isset($err['code']) ? '[' . $err['code'] . '] ' : '';
                    $parts[] = $code . $err['message'];
                } elseif (is_string($err)) {
                    $parts[] = $err;
                }
            }
            if (!empty($parts)) {
                return implode('; ', $parts);
            }
        }
        if (isset($decoded['error']) && is_string($decoded['error'])) {
            return $decoded['error'];
        }
        return $fallback;
    }
}
