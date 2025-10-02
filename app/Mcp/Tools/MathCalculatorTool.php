<?php

namespace App\Mcp\Tools;

use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Illuminate\Support\Facades\Log;

class MathCalculatorTool extends Tool
{
    protected string $name = 'math-calculator';
    protected string $title = 'Math Calculator';
    protected string $description = 'Performs basic math operations (addition, subtraction, multiplication, division) on two numbers.';

    public function handle(Request $request): Response
    {
        // Get the parameters from the request
        $number1 = $request->string('number1', '')->toString();
        $number2 = $request->string('number2', '')->toString();
        $operation = $request->string('operation', 'add')->toString();
        
        Log::info('Math Calculator Tool: Received request', [
            'number1' => $number1,
            'number2' => $number2,
            'operation' => $operation
        ]);
        
        // Validate that both numbers are provided
        if (empty($number1)) {
            Log::warning('Math Calculator Tool: Missing number1 parameter');
            return Response::error('Parameter "number1" is required');
        }
        
        if (empty($number2)) {
            Log::warning('Math Calculator Tool: Missing number2 parameter');
            return Response::error('Parameter "number2" is required');
        }
        
        // Convert strings to numbers and validate they are numeric
        if (!is_numeric($number1)) {
            Log::warning('Math Calculator Tool: Invalid number1', ['number1' => $number1]);
            return Response::error('Parameter "number1" must be a valid number');
        }
        
        if (!is_numeric($number2)) {
            Log::warning('Math Calculator Tool: Invalid number2', ['number2' => $number2]);
            return Response::error('Parameter "number2" must be a valid number');
        }
        
        // Convert to float to handle both integers and decimals
        $num1 = floatval($number1);
        $num2 = floatval($number2);
        
        // Validate operation
        $validOperations = ['add', 'subtract', 'multiply', 'divide'];
        if (!in_array($operation, $validOperations)) {
            Log::warning('Math Calculator Tool: Invalid operation', ['operation' => $operation]);
            return Response::error('Parameter "operation" must be one of: ' . implode(', ', $validOperations));
        }
        
        // Perform the calculation
        $result = null;
        $operationSymbol = '';
        
        switch ($operation) {
            case 'add':
                $result = $num1 + $num2;
                $operationSymbol = '+';
                break;
            case 'subtract':
                $result = $num1 - $num2;
                $operationSymbol = '-';
                break;
            case 'multiply':
                $result = $num1 * $num2;
                $operationSymbol = '*';
                break;
            case 'divide':
                if ($num2 == 0) {
                    Log::warning('Math Calculator Tool: Division by zero attempted');
                    return Response::error('Cannot divide by zero');
                }
                $result = $num1 / $num2;
                $operationSymbol = '/';
                break;
        }
        
        Log::info('Math Calculator Tool: Calculation completed', [
            'number1' => $num1,
            'number2' => $num2,
            'operation' => $operation,
            'result' => $result
        ]);
        
        // Return the result
        return Response::json([
            'number1' => $num1,
            'number2' => $num2,
            'operation' => $operation,
            'result' => $result,
            'expression' => "{$num1} {$operationSymbol} {$num2} = {$result}"
        ]);
    }
}