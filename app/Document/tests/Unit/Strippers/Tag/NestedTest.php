<?php

use Bindex\Document\TagStripper;

describe('[TagStripper] [nested] [unit] Should correct remove html', function () {
    test('When using nested tags', function () {
        $stripper = new TagStripper();
        $html = '<h1><p>Hello World!</p></h1>';

        $result = $stripper->strip($html);

        expect($result)->toBe('Hello World!');
    });
});
