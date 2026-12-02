<?php

test('el inicio exige iniciar sesión', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
