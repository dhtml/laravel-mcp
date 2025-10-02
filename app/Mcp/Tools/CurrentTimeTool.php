<?php

namespace App\Mcp\Tools;

use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;

class CurrentTimeTool extends Tool
{
    protected string $name = 'current-time';
    protected string $title = 'Current Time';
    protected string $description = 'Returns the current server time in ISO 8601 format.';

    public function handle(Request $request): Response
    {
        return Response::json([
            'time' => now()->toIso8601String(),
            'timezone' => config('app.timezone'),
        ]);
    }
}
