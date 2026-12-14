<?php

it('reports ok when the database and cache are reachable', function () {
    $this->getJson('/api/v1/health')
        ->assertOk()
        ->assertExactJson([
            'status' => 'ok',
            'release' => config('app.release'),
            'checks' => ['database' => 'ok', 'cache' => 'ok'],
        ]);
});

it('returns 503 when the database is unreachable', function () {
    config([
        'database.connections.unreachable' => ['driver' => 'sqlite', 'database' => '/nonexistent/dir/pos.sqlite'],
        'database.default' => 'unreachable',
    ]);

    $this->getJson('/api/v1/health')
        ->assertStatus(503)
        ->assertJsonPath('status', 'fail')
        ->assertJsonPath('checks.database', 'fail')
        ->assertJsonPath('checks.cache', 'ok');
});

it('answers unknown API paths with a JSON 404, not the SPA page', function () {
    $this->get('/api/v1/does-not-exist')
        ->assertNotFound()
        ->assertHeader('Content-Type', 'application/json');
});
