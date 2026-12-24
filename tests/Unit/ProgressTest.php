<?php

use App\Support\Progress;

it('returns 0 when there are no tasks', function () {
    expect(Progress::percent(0, 0))->toBe(0);
});

it('rounds the percentage', function () {
    expect(Progress::percent(2, 3))->toBe(66);
});
