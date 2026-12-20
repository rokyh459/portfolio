<?php
// Called with internal dataset names only.
function portfolioContent(string $name): array
{
    static $cache = [];
    return $cache[$name] ??= json_decode(
        file_get_contents(__DIR__.'/content/'.$name.'.json'), true, 512, JSON_THROW_ON_ERROR
    );
}
