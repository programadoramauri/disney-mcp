<?php

namespace App\Mcp\Resources;

use Laravel\Mcp\Resources\Resource;
use Laravel\Mcp\Attributes\Name;
use Laravel\Mcp\Attributes\Description;
use Laravel\Mcp\Attributes\Uri;
use Laravel\Mcp\Attributes\MimeType;
use Laravel\Mcp\Facades\Response;
use App\Mcp\DisneyApiService;

#[Name('featured-characters')]
#[Description('Retorna uma seleção aleatória de personagens Disney em destaque. Cada leitura retorna personagens diferentes.')]
#[Uri('disney://characters/featured')]
#[MimeType('application/json')]
class FeaturedCharactersResource extends Resource
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function handle(): array
    {
        $characters = $this->disneyApi->getRandomCharacters(5);

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        $data = [
            'resource' => 'featured-characters',
            'title' => 'Personagens em Destaque',
            'total' => count($formattedCharacters),
            'characters' => $formattedCharacters,
        ];

        return Response::text(json_encode($data, JSON_UNESCAPED_UNICODE));
    }
}
