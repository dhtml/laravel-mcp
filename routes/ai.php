<?php

use Laravel\Mcp\Facades\Mcp;
use App\Mcp\Servers\WeatherServer;

Mcp::web('/mcp/weather', WeatherServer::class);
    //->middleware('auth:sanctum'); // or Passport for OAuth
