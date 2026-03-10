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
#[Name('search-tv-shows')]
#[Description('Busca personagens da Disney associados a uma série de TV. Retorna todos os personagens que aparecem na série informada.')]
class SearchTvShowsTool extends Tool
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function schema(JsonSchema $schema): array
    {
        return $schema->string(
            name: 'tv_show',
            description: 'Nome da série de TV Disney. Ex: DuckTales, Kim Possible, Gravity Falls.',
            required: true
        );
    }

    public function handle(array $arguments): array
    {
        $validated = $arguments['request']->validate([
            'tv_show' => 'required|string|min:1',
        ], [
            'tv_show.required' => 'O nome da série de TV é obrigatório.',
            'tv_show.string' => 'O nome deve ser uma string.',
            'tv_show.min' => 'O nome deve ter pelo menos 1 caractere.',
        ]);

        $tvShow = $validated['tv_show'];
        $characters = $this->disneyApi->searchByTvShow($tvShow);

        if (empty($characters)) {
            return Response::text("Nenhum personagem encontrado para a série '{$tvShow}'.");
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        return Response::structured([
            'total' => count($formattedCharacters),
            'tv_show' => $tvShow,
            'characters' => $formattedCharacters,
        ]);
    }
}
