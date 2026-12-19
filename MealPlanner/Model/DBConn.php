<?php
class DBConn
{
    public function connect(): PDO
    {
        $config = ['host'=>'localhost','username'=>'root','password'=>'','database'=>'recipe_book','charset'=>'utf8mb4'];
        $local = __DIR__ . '/../database/local-config.php';
        if (is_file($local)) $config = array_merge($config, require $local);
        $dsn = 'mysql:host='.$config['host'].';dbname='.$config['database'].';charset='.($config['charset'] ?? 'utf8mb4');
        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
