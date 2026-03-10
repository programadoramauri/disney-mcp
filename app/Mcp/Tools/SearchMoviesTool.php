<?php

namespace App\Mcp\Tools;

use Laravel\Mcp\Tools\Tool;
use Laravel\Mcp\Tools\IsReadOnly;
use Laravel\Mcp\Tools\IsIdempotent;
use Laravel\Mcp\Tools\JsonSchema;
use Laravel\Mcp\Facades\Response;
use App\Mcp\DisneyApiService;

#[IsReadOnly]
#[IsIdempotent]
#[Name('search-movies')]
#[Description('Busca personagens da Disney associados a um filme. Retorna todos os personagens que aparecem no filme informado.')]
class SearchMoviesTool extends Tool
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function schema(JsonSchema $schema): array
    {
        return $schema->string(
            name: 'movie',
            description: 'Título do filme Disney. Ex: The Lion King, Frozen, Aladdin.',
            required: true
        );
    }

    public function handle(array $arguments): array
    {
        $validated = $arguments['request']->validate([
            'movie' => 'required|string|min:1',
        ], [
            'movie.required' => 'O título do filme é obrigatório.',
            'movie.string' => 'O título deve ser uma string.',
            'movie.min' => 'O título deve ter pelo menos 1 caractere.',
        ]);

        $movie = $validated['movie'];
        $characters = $this->disneyApi->searchByMovie($movie);

        if (empty($characters)) {
            return Response::text("Nenhum personagem encontrado para o filme '{$movie}'.");
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        return Response::structured([
            'total' => count($formattedCharacters),
            'movie' => $movie,
            'characters' => $formattedCharacters,
        ]);
    }
}
