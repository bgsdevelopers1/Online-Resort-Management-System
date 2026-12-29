<?php
require_once dirname(__DIR__) . '/includes/D1Client.php';

class DBConnection
{
    /** @var D1Client|null */
    private static $sharedClient = null;

    /** @var D1Client */
    public $conn;

    public function __construct()
    {
        if (self::$sharedClient === null) {
            self::$sharedClient = new D1Client();
        }
        $this->conn = self::$sharedClient;
    }

    public function __destruct()
    {
        // Shared stateless HTTP client does not need closing.
    }
}
