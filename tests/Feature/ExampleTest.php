<?php

test('the home page redirects to the student grade dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect('/admin');
});
