# Laravel MCP Server

A Laravel-based Model Context Protocol (MCP) server that provides various tools for AI assistants to interact with external APIs and perform calculations.

## Overview

This project implements an MCP server using Laravel that exposes tools for:
- 🌤️ **Weather Information** - Get current weather data for any city
- 🧮 **Math Calculations** - Perform basic arithmetic operations
- 🕐 **Current Time** - Get the current timestamp

## Prerequisites

- PHP 8.1 or higher
- Laravel 10.x
- Composer
- OpenWeatherMap API key (for weather functionality)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-mcp
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure API keys**
   Add your OpenWeatherMap API key to `.env`:
   ```env
   OPENWEATHER_API_KEY=your_api_key_here
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

## Available Tools

### 1. Current Weather Tool
Get current weather information for any city worldwide.

**Tool Name:** `current-weather`

**Parameters:**
- `city` (required): Name of the city

**Example Request:**
```json
{
  "jsonrpc": "2.0",
  "id": "1",
  "method": "tools/call",
  "params": {
    "name": "current-weather",
    "arguments": {
      "city": "London"
    }
  }
}
```

**Response:**
```json
{
  "city": "London",
  "lat": 51.5074,
  "lon": -0.1278,
  "temp": 15.2,
  "feels_like": 14.8,
  "humidity": 72,
  "pressure": 1013,
  "conditions": "partly cloudy",
  "wind_speed": 3.1,
  "visibility": 10000,
  "cloudiness": 40
}
```

### 2. Math Calculator Tool
Perform basic arithmetic operations on two numbers.

**Tool Name:** `math-calculator`

**Parameters:**
- `number1` (required): First number
- `number2` (required): Second number
- `operation` (optional): Operation type - `add`, `subtract`, `multiply`, `divide` (default: `add`)

**Example Request:**
```json
{
  "jsonrpc": "2.0",
  "id": "2",
  "method": "tools/call",
  "params": {
    "name": "math-calculator",
    "arguments": {
      "number1": "10",
      "number2": "5",
      "operation": "multiply"
    }
  }
}
```

**Response:**
```json
{
  "number1": 10,
  "number2": 5,
  "operation": "multiply",
  "result": 50,
  "expression": "10 * 5 = 50"
}
```

### 3. Current Time Tool
Get the current timestamp.

**Tool Name:** `current-time`

**Example Request:**
```json
{
  "jsonrpc": "2.0",
  "id": "3",
  "method": "tools/call",
  "params": {
    "name": "current-time",
    "arguments": {}
  }
}
```

## Creating Custom Tools

### Step 1: Create the Tool Class

Create a new PHP class in `app/Mcp/Tools/` that extends `Laravel\Mcp\Server\Tool`:

```php
<?php

namespace App\Mcp\Tools;

use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Illuminate\Support\Facades\Log;

class YourCustomTool extends Tool
{
    protected string $name = 'your-tool-name';
    protected string $title = 'Your Tool Title';
    protected string $description = 'Description of what your tool does.';

    public function handle(Request $request): Response
    {
        // Get parameters from request
        $param = $request->string('parameter_name', '')->toString();
        
        // Add logging for debugging
        Log::info('Your Tool: Received request', ['param' => $param]);
        
        // Validate inputs
        if (empty($param)) {
            return Response::error('Parameter "parameter_name" is required');
        }
        
        // Perform your logic here
        $result = $this->doSomething($param);
        
        // Return response
        return Response::json([
            'input' => $param,
            'result' => $result
        ]);
    }
    
    private function doSomething($input)
    {
        // Your custom logic
        return strtoupper($input);
    }
}
```

### Step 2: Register the Tool

Add your tool to the server class in `app/Mcp/Servers/WeatherServer.php`:

```php
<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use App\Mcp\Tools\CurrentWeatherTool;
use App\Mcp\Tools\CurrentTimeTool;
use App\Mcp\Tools\MathCalculatorTool;
use App\Mcp\Tools\YourCustomTool; // Add your tool

class WeatherServer extends Server
{
    protected array $tools = [
        CurrentWeatherTool::class,
        CurrentTimeTool::class,
        MathCalculatorTool::class,
        YourCustomTool::class, // Register your tool
    ];
}
```

### Step 3: Important Implementation Notes

1. **Parameter Handling**: Always use `->toString()` when getting string parameters:
   ```php
   $param = $request->string('param_name', '')->toString();
   ```

2. **Validation**: Always validate required parameters and return helpful error messages:
   ```php
   if (empty($param)) {
       return Response::error('Parameter "param_name" is required');
   }
   ```

3. **Logging**: Add comprehensive logging for debugging:
   ```php
   Log::info('Tool Name: Action description', ['data' => $data]);
   ```

4. **Error Handling**: Handle external API failures gracefully:
   ```php
   if (!$response->successful()) {
       Log::error('API failed', ['status' => $response->status()]);
       return Response::error('Failed to fetch data');
   }
   ```

## Testing Tools

### Using JSON-RPC Requests

You can test tools directly using HTTP requests to your Laravel server:

```bash
curl -X POST http://localhost:8000/mcp \
  -H "Content-Type: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "id": "1",
    "method": "tools/call",
    "params": {
      "name": "your-tool-name",
      "arguments": {
        "parameter": "value"
      }
    }
  }'
```

### List Available Tools

```bash
curl -X POST http://localhost:8000/mcp \
  -H "Content-Type: application/json" \
  -d '{
    "jsonrpc": "2.0",
    "id": "1",
    "method": "tools/list"
  }'
```

## Debugging

### Viewing Logs

Monitor your Laravel logs for debugging information:

```bash
tail -f storage/logs/laravel.log
```

### Common Issues

1. **"Parameter must be a valid number"**: Ensure you're using `->toString()` on string parameters
2. **Class name conflicts**: Use specific, unique class names to avoid conflicts with dependencies
3. **API key issues**: Check that environment variables are properly loaded
4. **Tool not found**: Ensure the tool is registered in the server class

## Project Structure

```
app/
├── Mcp/
│   ├── Servers/
│   │   └── WeatherServer.php     # MCP Server registration
│   └── Tools/                    # Individual tool implementations
│       ├── CurrentWeatherTool.php
│       ├── CurrentTimeTool.php
│       └── MathCalculatorTool.php
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Implement your tool following the guidelines above
4. Add appropriate tests
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## API Credits

- Weather data provided by [OpenWeatherMap](https://openweathermap.org/)
- Geocoding services by OpenWeatherMap Geocoding API

## Support

For issues and questions:
1. Check the logs in `storage/logs/laravel.log`
2. Ensure all environment variables are properly configured
3. Verify API keys are valid and have appropriate permissions
4. Open an issue on GitHub with detailed error messages and logs
