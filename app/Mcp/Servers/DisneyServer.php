<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use Laravel\Mcp\Attributes\Name;
use Laravel\Mcp\Attributes\Version;
use Laravel\Mcp\Attributes\Instructions;
use App\Mcp\Tools\SearchCharactersTool;
use App\Mcp\Tools\SearchMoviesTool;
use App\Mcp\Tools\SearchTvShowsTool;
use App\Mcp\Tools\SearchVideoGamesTool;
use App\Mcp\Resources\FeaturedCharactersResource;
use App\Mcp\Prompts\QuizDisneyPrompt;
use App\Mcp\Prompts\SurpriseMePrompt;
use App\Mcp\Prompts\RecommendSomethingPrompt;

#[Name('Disney MCP')]
#[Version('1.0.0')]
#[Instructions('Servidor MCP para explorar o universo Disney. Permite buscar personagens, filmes, séries e videogames, além de oferecer prompts interativos como quiz e recomendações.')]
class DisneyServer extends Server
{
    protected array $tools = [
        SearchCharactersTool::class,
        SearchMoviesTool::class,
        SearchTvShowsTool::class,
        SearchVideoGamesTool::class,
    ];

    protected array $resources = [
        FeaturedCharactersResource::class,
    ];

    protected array $prompts = [
        QuizDisneyPrompt::class,
        SurpriseMePrompt::class,
        RecommendSomethingPrompt::class,
    ];
}
