<?php

namespace App\Mcp\Tools;

use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrentWeatherTool extends Tool
{
    protected string $name = 'current-weather';
    protected string $title = 'Current Weather';
    protected string $description = 'Fetches current weather for a given city using OpenWeatherMap\'s free Current Weather API.';

    public function handle(Request $request): Response
    {
        $city = $request->string('city', '');
        
        if (empty($city)) {
            return Response::error('City parameter is required');
        }

        $apiKey = env('OPENWEATHER_API_KEY', 'demo');
        
        // Log the API key being used (masked for security)
        Log::info('Weather Tool: Using API key', ['api_key_length' => strlen($apiKey)]);
        
        // First, get coordinates for the city using Geocoding API
        $geocodeUrl = "http://api.openweathermap.org/geo/1.0/direct";
        $geocodeParams = [
            'q' => $city,
            'limit' => 1,
            'appid' => $apiKey,
        ];
        
        Log::info('Weather Tool: Making geocoding request', [
            'url' => $geocodeUrl,
            'params' => array_merge($geocodeParams, ['appid' => '[MASKED]'])
        ]);
        
        $geocodeResponse = Http::get($geocodeUrl, $geocodeParams);
        
        Log::info('Weather Tool: Geocoding response received', [
            'status' => $geocodeResponse->status(),
            'successful' => $geocodeResponse->successful(),
            'response_size' => strlen($geocodeResponse->body())
        ]);
        
        if (!$geocodeResponse->successful()) {
            Log::error('Weather Tool: Geocoding failed', [
                'status' => $geocodeResponse->status(),
                'response' => $geocodeResponse->body()
            ]);
            return Response::error('Failed to fetch location coordinates');
        }
        
        $geocodeData = $geocodeResponse->json();
        
        Log::info('Weather Tool: Geocoding data parsed', [
            'data_count' => count($geocodeData),
            'first_result' => $geocodeData[0] ?? null
        ]);
        
        if (empty($geocodeData)) {
            Log::warning('Weather Tool: No location found for city', ['city' => $city]);
            return Response::error('Location not found');
        }
        
        $lat = $geocodeData[0]['lat'];
        $lon = $geocodeData[0]['lon'];
        $locationName = $geocodeData[0]['name'];
        
        Log::info('Weather Tool: Extracted coordinates', [
            'lat' => $lat,
            'lon' => $lon,
            'location_name' => $locationName
        ]);
        
        // Now get weather data using the free Current Weather API
        $weatherUrl = "https://api.openweathermap.org/data/2.5/weather";
        $weatherParams = [
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $apiKey,
            'units' => 'metric',
        ];
        
        Log::info('Weather Tool: Making Current Weather API request', [
            'url' => $weatherUrl,
            'params' => array_merge($weatherParams, ['appid' => '[MASKED]'])
        ]);
        
        $response = Http::get($weatherUrl, $weatherParams);
        
        Log::info('Weather Tool: Current Weather API response received', [
            'status' => $response->status(),
            'successful' => $response->successful(),
            'response_size' => strlen($response->body())
        ]);
        
        if (!$response->successful()) {
            Log::error('Weather Tool: Current Weather API failed', [
                'status' => $response->status(),
                'response' => $response->body(),
                'headers' => $response->headers()
            ]);
            return Response::error('Failed to fetch weather data');
        }
        
        $data = $response->json();
        
        Log::info('Weather Tool: Weather data parsed', [
            'has_main' => isset($data['main']),
            'has_weather' => isset($data['weather']),
            'data_keys' => array_keys($data ?? []),
            'main_keys' => isset($data['main']) ? array_keys($data['main']) : null
        ]);

        $responseData = [
            'city'       => $locationName,
            'lat'        => $lat,
            'lon'        => $lon,
            'temp'       => $data['main']['temp'] ?? null,
            'feels_like' => $data['main']['feels_like'] ?? null,
            'humidity'   => $data['main']['humidity'] ?? null,
            'pressure'   => $data['main']['pressure'] ?? null,
            'conditions' => $data['weather'][0]['description'] ?? 'N/A',
            'wind_speed' => $data['wind']['speed'] ?? null,
            'visibility' => $data['visibility'] ?? null,
            'cloudiness' => $data['clouds']['all'] ?? null,
        ];

        Log::info('Weather Tool: Returning response', ['response_data' => $responseData]);

        return Response::json($responseData);
    }
}
