<?php

use Bindex\Linguistics\Packer;

describe('Packer should correctly pack the text into an array', function () {
    test('When plain text is transmitted', function () {
        $packer = new Packer();
        $text = "This is a simple text.";

        $result = $packer->pack($text);

        expect($result)->toBe(['This', 'is', 'a', 'simple', 'text.']);
    });

    test('When text is sent with spaces around the edges', function () {
        $packer = new Packer();
        $text = " This is a simple text.  ";

        $result = $packer->pack($text);

        expect($result)->toBe(['This', 'is', 'a', 'simple', 'text.']);
    });

    test('When text has spaces in the middle', function () {
        $packer = new Packer();
        $text = "This     is a  simple  text.";

        $result = $packer->pack($text);

        expect($result)->toBe(['This', 'is', 'a', 'simple', 'text.']);
    });

    test('When the text has special symbols', function () {
        $packer = new Packer();
        $text = "Thi$ 1s a s@mp1e text.";

        $result = $packer->pack($text);

        expect($result)->toBe(['Thi$', '1s', 'a', 's@mp1e', 'text.']);
    });
});
