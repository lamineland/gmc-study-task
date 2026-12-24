<?php

test('the application redirects to the tasks API', function () {
    $response = $this->get('/');

    $response->assertRedirect('/api/tasks');
});

test('the tasks path redirects to the tasks API', function () {
    $response = $this->get('/tasks');

    $response->assertRedirect('/api/tasks');
});
