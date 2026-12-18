<?php

use Bindex\Document\TagStripper;

describe('[TagStripper] [broken] [unit] Should correct remove html', function () {
    test('When tags is not valid', function () {
        $stripper = new TagStripper();
        $html = '<p>Hello World!</h1>';

        $result = $stripper->strip($html);

        expect($result)->toBe('Hello World!');
    });
});
