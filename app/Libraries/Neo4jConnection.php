<?php

namespace App\Libraries;

use Laudis\Neo4j\ClientBuilder;
use Laudis\Neo4j\Authentication\Authenticate;
use Laudis\Neo4j\Databags\SessionConfiguration;
use Laudis\Neo4j\Contracts\ClientInterface;

class Neo4jConnection
{
    private static ?ClientInterface $client = null;

    public static function connect(): ClientInterface
    {
        if (self::$client !== null) {
            return self::$client;
        }

        $uri = env('NEO4J_URI');
        $username = env('NEO4J_USERNAME');
        $password = env('NEO4J_PASSWORD');
        $database = env('NEO4J_DATABASE', 'neo4j');

        if (!$uri || !$username || !$password) {
            throw new \RuntimeException(
                'Neo4j credentials are missing.'
            );
        }

        self::$client = ClientBuilder::create()
            ->withDriver(
                'default',
                $uri,
                Authenticate::basic($username, $password)
            )
            ->withDefaultDriver('default')
            ->withDefaultSessionConfiguration(
                SessionConfiguration::default()
                    ->withDatabase($database)
            )
            ->build();

        return self::$client;
    }
}
