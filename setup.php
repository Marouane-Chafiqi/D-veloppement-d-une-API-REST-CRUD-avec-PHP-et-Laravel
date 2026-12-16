<?php
// Configure le .env de Laravel pour MySQL et crée la base de données.
// Usage : php setup.php <dossier_projet> <db_user> <db_pass> [db_name] [db_host] [db_port]

$dir  = $argv[1] ?? '';
$user = ($argv[2] ?? '') !== '' ? $argv[2] : 'root';
$pass = $argv[3] ?? '';
$name = ($argv[4] ?? '') !== '' ? $argv[4] : 'lab8';
$host = ($argv[5] ?? '') !== '' ? $argv[5] : '127.0.0.1';
$port = ($argv[6] ?? '') !== '' ? $argv[6] : '3306';

if ($dir === '' || !is_dir($dir)) {
    fwrite(STDERR, "Dossier projet introuvable : $dir\n");
    exit(1);
}

$envFile = $dir . DIRECTORY_SEPARATOR . '.env';
if (!is_file($envFile)) {
    copy($dir . DIRECTORY_SEPARATOR . '.env.example', $envFile);
}
$env = file_get_contents($envFile);

$quote = function (string $v): string {
    return ($v !== '' && preg_match('/[^A-Za-z0-9_.\-:\/]/', $v))
        ? '"' . addcslashes($v, '"\\') . '"'
        : $v;
};

$values = [
    'APP_NAME'      => 'LAB 8 API',
    'APP_URL'       => 'http://127.0.0.1:8000',
    'DB_CONNECTION' => 'mysql',
    'DB_HOST'       => $host,
    'DB_PORT'       => $port,
    'DB_DATABASE'   => $name,
    'DB_USERNAME'   => $user,
    'DB_PASSWORD'   => $pass,
];

foreach ($values as $key => $value) {
    $line    = $key . '=' . $quote($value);
    $pattern = '/^#?\s*' . preg_quote($key, '/') . '=.*$/m';
    if (preg_match($pattern, $env)) {
        $env = preg_replace_callback($pattern, fn () => $line, $env, 1);
    } else {
        $env .= PHP_EOL . $line;
    }
}
file_put_contents($envFile, $env);
echo "[OK] .env configuré (MySQL, base : $name)\n";

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "[OK] Base de données `$name` prête\n";
} catch (PDOException $e) {
    fwrite(STDERR, "[ERREUR] Connexion MySQL impossible : " . $e->getMessage() . "\n");
    fwrite(STDERR, "Vérifiez que MySQL est démarré et que l'utilisateur / mot de passe sont corrects.\n");
    exit(2);
}
