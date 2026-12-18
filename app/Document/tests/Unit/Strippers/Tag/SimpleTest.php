<?php

use Bindex\Document\TagStripper;

describe('[TagStripper] [simple] [unit] Should correct remove html', function () {
    test('When using simple tag', function () {
        $stripper = new TagStripper();
        $html = '<h1>Hello World!</h1>';

        $result = $stripper->strip($html);

        expect($result)->toBe('Hello World!');
    });
});
