<?php

use Bindex\Document\TagStripper;

describe('[TagStripper] [attributes] [unit] Should correct remove html', function () {
    test('When using tags with attributes', function () {
        $stripper = new TagStripper();
        $html = '<h1 class="heading"><p id="content" data-custom="paragraph">Hello World!</p></h1>';

        $result = $stripper->strip($html);

        expect($result)->toBe('Hello World!');
    });
});
