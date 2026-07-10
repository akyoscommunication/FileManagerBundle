<?php

namespace Akyos\FileManagerBundle\Http;

use Symfony\Component\HttpFoundation\Request;

final class RequestInput
{
    private function __construct()
    {
    }

    public static function get(Request $request, string $key, mixed $default = null): mixed
    {
        if ($request->attributes->has($key)) {
            return $request->attributes->get($key);
        }

        if ($request->query->has($key)) {
            return $request->query->get($key);
        }

        if ($request->request->has($key)) {
            return $request->request->get($key);
        }

        return $default;
    }
}
