<?php

namespace App\Support;

/**
 * Reads one value from a request. An address or a form can send a list where one value belongs
 * (?token[]=x). PHP cannot turn that into text. A list therefore counts as nothing sent.
 */
class Input
{
    public static function text(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }
}
