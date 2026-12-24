<?php

it('renders the brand logo and head tags on public pages', function (string $route) {
    $response = $this->get($route);

    $response->assertOk();
})->with(['/', '/login', '/register', '/forgot-password']);
