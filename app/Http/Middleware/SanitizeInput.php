<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    protected array $except = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();
        if (!empty($input)) {
            $sanitized = $this->cleanArray($input);
            $request->merge($sanitized);
        }

        return $next($request);
    }

    protected function cleanArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array((string) $key, $this->except, true)) {
                continue;
            }
            if (is_array($value)) {
                $data[$key] = $this->cleanArray($value);
            } elseif (is_string($value)) {
                $data[$key] = trim(str_replace("\0", '', $value));
            }
        }

        return $data;
    }
}
