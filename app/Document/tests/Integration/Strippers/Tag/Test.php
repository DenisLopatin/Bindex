<?php

use Bindex\Document\TagStripper;

describe('[TagStripper] [simple] [integration] Should correct remove html', function () {
    test('When passing an HTML document', function () {
        $stripper = new TagStripper();
        $html = file_get_contents(__DIR__ . '/input.html');
        $expected = file_get_contents(__DIR__ . '/expected');

        $result = $stripper->strip($html);

        expect($result)->toBe($expected);
    });
});
