<?php

if (! function_exists('ecs_storage_url')) {
    function ecs_storage_url(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
