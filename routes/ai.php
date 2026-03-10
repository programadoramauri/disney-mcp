<?php

use Laravel\Mcp\Facades\Mcp;
use App\Mcp\Servers\DisneyServer;

Mcp::web('/mcp/disney', DisneyServer::class);
Mcp::local('disney', DisneyServer::class);
