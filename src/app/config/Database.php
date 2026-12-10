<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use MongoDB\Client;

class Database
{
    private Client $client;

    public function __construct()
    {
        $username = 'wai_web';
        $password = 'w@i_w3b';

        $uri = sprintf(
            'mongodb://%s:%s@127.0.0.1:27017/wai?authSource=wai',
            rawurlencode($username),
            rawurlencode($password)
        );

        $this->client = new Client($uri);
    }



    public function getDatabase(): \MongoDB\Database
    {
        return $this->client->selectDatabase('wai');
    }
}