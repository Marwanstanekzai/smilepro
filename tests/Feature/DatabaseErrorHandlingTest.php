<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Route;
use PDOException;
use Tests\TestCase;

class DatabaseErrorHandlingTest extends TestCase
{
    public function test_pdo_exception_renders_clean_database_error_page(): void
    {
        Route::get('/_test/pdo-error', function () {
            throw new PDOException('SQLSTATE[HY000] [2002] Connection refused root@127.0.0.1');
        });

        $response = $this->get('/_test/pdo-error');

        $response->assertStatus(503);
        $response->assertSee('Er is momenteel een probleem met de databaseverbinding. Probeer het later opnieuw.');
        $response->assertDontSee('SQLSTATE');
        $response->assertDontSee('Connection refused');
        $response->assertDontSee('root@127.0.0.1');
        $response->assertDontSee('sidebar');
    }

    public function test_query_exception_renders_clean_database_error_page(): void
    {
        Route::get('/_test/query-error', function () {
            throw new QueryException(
                'mysql',
                'select * from users where password = ?',
                ['secret123'],
                new PDOException('SQLSTATE[42S02]: Base table or view not found')
            );
        });

        $response = $this->get('/_test/query-error');

        $response->assertStatus(503);
        $response->assertSee('Er is momenteel een probleem met de databaseverbinding. Probeer het later opnieuw.');
        $response->assertDontSee('SQLSTATE');
        $response->assertDontSee('secret123');
        $response->assertDontSee('select * from users');
    }

    public function test_json_request_receives_safe_503_json_on_database_error(): void
    {
        Route::get('/_test/json-pdo-error', function () {
            throw new PDOException('SQLSTATE[HY000] [1045] Access denied for user root');
        });

        $response = $this->getJson('/_test/json-pdo-error');

        $response->assertStatus(503);
        $response->assertExactJson([
            'message' => 'Er is momenteel een probleem met de databaseverbinding. Probeer het later opnieuw.',
        ]);
        $response->assertDontSee('SQLSTATE');
        $response->assertDontSee('Access denied');
    }
}
