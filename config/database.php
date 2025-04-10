<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Production Database - Aspirant
        'prod-asp-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_ASP'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Development Database - Aspirant
        'dev-asp-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_DEV'),
            'port' => env('DB_PORT'),
            'database' => env('DB_DEVE_ASP'),
            'username' => env('DB_USERNAME_DEV'),
            'password' => env('DB_PASSWORD_DEV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Staging Database - Aspirant
        'stag-asp-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_DEV'),
            'port' => env('DB_PORT'),
            'database' => env('DB_STAG_ASP'),
            'username' => env('DB_USERNAME_DEV'),
            'password' => env('DB_PASSWORD_DEV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Old Database - Aspirant
        'old-asp-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_OLD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_OLD_ASP'),
            'username' => env('DB_USERNAME_OLD'),
            'password' => env('DB_PASSWORD_OLD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Production Database - School
        'prod-sch-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_SCH'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Development Database - School
        'dev-sch-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_DEV'),
            'port' => env('DB_PORT'),
            'database' => env('DB_DEVE_SCH'),
            'username' => env('DB_USERNAME_DEV'),
            'password' => env('DB_PASSWORD_DEV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

         # Staging Database - School
        'stag-sch-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_DEV'),
            'port' => env('DB_PORT'),
            'database' => env('DB_STAG_SCH'),
            'username' => env('DB_USERNAME_DEV'),
            'password' => env('DB_PASSWORD_DEV'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Question - Bank
        'qbank-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_QUES_BANK'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Classmate
        'neet-sch-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_SCH_V2'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # Classmate
        'prayer-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_PRY'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # STAFF
        'staff-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_OAS'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # STAFF
        'chat-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_CHAT'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # mediaEnquiry
        'media-enquiry-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_ENQUIRY'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # STAFF
        'careermate-proxy-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_CAREER_PROXY'),
            'port' => env('DB_PORT'),
            'database' => env('DB_CAREER_DB'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

        # STAFF
        'school-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_DOTNET'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],


         # Vidhvaa School (DOT NET)
         'school-result-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_DOT_NET_SCH'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
            # 'sslmode' => env('DB_SSLMODE', 'prefer'),
            # 'options'   => [
            #     PDO::MYSQL_ATTR_SSL_CERT => 'certificates/vidhvaain_key.pem',
            # ],
        ],

       

         # Vidhvaa Chat App 
         'chat-app-db' => [
            'driver' => 'mysql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST_PROD'),
            'port' => env('DB_PORT'),
            'database' => env('DB_PROD_DOT_NET_SCH'),
            'username' => env('DB_USERNAME_PROD'),
            'password' => env('DB_PASSWORD_PROD'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => false,
            'engine' => null,
        ],


        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            # 'sslmode' => 'prefer',
        ],
       'mongodb' => [
            'driver' => 'mongodb',
            'dsn' => env('MONGO_URL'),
            'database' => 'campaign',
        ],

        'jesusdb' => [
            'driver' => 'mongodb',
            'dsn' => env('MONGO_URL'),
            'database' => 'jesusthemessenger',
        ],

        'careermatedb' => [
            'driver' => 'mongodb',
            'dsn' => env('MONGO_URL'),
            'database' => 'careermate',
        ],
          
        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
