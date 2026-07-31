<?php
declare(strict_types=1);

$required = [
    'HETEML_DB_PASSWORD',
    'LEFTWINDOW_ADMIN_PASSWORD',
    'LEFTWINDOW_SETUP_TOKEN',
    'LEFTWINDOW_CONFIG_OUTPUT',
];

foreach ($required as $name) {
    if (!is_string(getenv($name)) || getenv($name) === '') {
        fwrite(STDERR, "Missing required environment value: {$name}\n");
        exit(1);
    }
}

$output = rtrim((string) getenv('LEFTWINDOW_CONFIG_OUTPUT'), '/');
if (!is_dir($output) && !mkdir($output, 0700, true) && !is_dir($output)) {
    throw new RuntimeException('Could not create configuration output directory.');
}

$databaseConfig = <<<'PHP'
<?php
declare(strict_types=1);

return [
    'database' => [
        'host' => 'mysql810.phy.heteml.lan',
        'port' => 3306,
        'name' => '_leftwindow',
        'user' => '_leftwindow',
        'password' => %s,
        'charset' => 'utf8mb4',
        'ip_hash_key' => %s,
    ],
];
PHP;

$setupConfig = <<<'PHP'
<?php
declare(strict_types=1);

return [
    'token' => %s,
    'username' => 'leftsidelady',
    'password_hash' => %s,
];
PHP;

file_put_contents(
    $output . '/database.local.php',
    sprintf(
        $databaseConfig,
        var_export((string) getenv('HETEML_DB_PASSWORD'), true),
        var_export(hash('sha256', 'leftwindow-bbs-ip:' . (string) getenv('HETEML_DB_PASSWORD')), true)
    ) . PHP_EOL,
    LOCK_EX
);
chmod($output . '/database.local.php', 0600);

file_put_contents(
    $output . '/setup.local.php',
    sprintf(
        $setupConfig,
        var_export((string) getenv('LEFTWINDOW_SETUP_TOKEN'), true),
        var_export(password_hash((string) getenv('LEFTWINDOW_ADMIN_PASSWORD'), PASSWORD_DEFAULT), true)
    ) . PHP_EOL,
    LOCK_EX
);
chmod($output . '/setup.local.php', 0600);
