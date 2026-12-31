<?php

test('the application redirects root to admin login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/admin/login');
});