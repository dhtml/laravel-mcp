<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use App\Mcp\Tools\CurrentWeatherTool;
use App\Mcp\Tools\CurrentTimeTool;
use App\Mcp\Tools\MathCalculatorTool;

class WeatherServer extends Server
{
    protected array $tools = [
        CurrentWeatherTool::class,
        CurrentTimeTool::class,
        MathCalculatorTool::class
    ];
}
