<?php
if (extension_loaded('mysqli')) { exit("The fixture requires php -n without mysqli."); }
const MYSQLI_REPORT_ERROR=1, MYSQLI_REPORT_STRICT=2, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT=3, MYSQLI_CLIENT_SSL=4;
function mysqli_report($mode) {}
function mysqli_init() { return new mysqli; }
function mysqli_ssl_set(...$args) {}
function mysqli_options(...$args) {}
function mysqli_real_connect($conn, $host, $user, $secret, ...$rest) {
    if ($secret !== 'isolated-db-value') throw new RuntimeException('Test fixture DB setup failed');
}
function mysqli_set_charset(...$args) {}
class mysqli {
    function prepare($sql) { return new FixtureQuery($sql); }
}
class FixtureQuery {
    private array $args=[];
    function __construct(private string $sql) {}
    function execute($args=[]) { $this->args=$args; return true; }
    function get_result() { return $this; }
    function fetch_assoc() {
        $key=$this->args[0] ?? null;
        if (!in_array($key,['valid-fixture',37],true)) return null;
        return ['admin_id'=>37, 'first_name'=>'Local', 'last_name'=>'Fixture',
                'username'=>'valid-fixture', 'email'=>'fixture@example.invalid', 'status'=>'Active',
                'role'=>'Admin', 'password'=>password_hash('synthetic-form-value', PASSWORD_BCRYPT, ['cost'=>4])];
    }
    function close() {}
}
