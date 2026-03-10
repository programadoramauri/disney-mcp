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
#[Name('search-video-games')]
#[Description('Busca personagens da Disney associados a um videogame. Retorna todos os personagens que aparecem no jogo informado.')]
class SearchVideoGamesTool extends Tool
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function schema(JsonSchema $schema): array
    {
        return $schema->string(
            name: 'game',
            description: 'Nome do videogame Disney. Ex: Kingdom Hearts, Disney Infinity, Epic Mickey.',
            required: true
        );
    }

    public function handle(array $arguments): array
    {
        $validated = $arguments['request']->validate([
            'game' => 'required|string|min:1',
        ], [
            'game.required' => 'O nome do videogame é obrigatório.',
            'game.string' => 'O nome deve ser uma string.',
            'game.min' => 'O nome deve ter pelo menos 1 caractere.',
        ]);

        $game = $validated['game'];
        $characters = $this->disneyApi->searchByVideoGame($game);

        if (empty($characters)) {
            return Response::text("Nenhum personagem encontrado para o videogame '{$game}'.");
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        return Response::structured([
            'total' => count($formattedCharacters),
            'game' => $game,
            'characters' => $formattedCharacters,
        ]);
    }
}
