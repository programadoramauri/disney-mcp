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
#[Name('search-characters')]
#[Description('Busca personagens da Disney pelo nome. Retorna lista com filmes, séries e jogos associados a cada personagem encontrado.')]
class SearchCharactersTool extends Tool
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function schema(JsonSchema $schema): array
    {
        return $schema->string(
            name: 'name',
            description: 'Nome do personagem Disney. Ex: Mickey, Elsa, Simba.',
            required: true
        );
    }

    public function handle(array $arguments): array
    {
        $validated = $arguments['request']->validate([
            'name' => 'required|string|min:1',
        ], [
            'name.required' => 'O nome do personagem é obrigatório.',
            'name.string' => 'O nome deve ser uma string.',
            'name.min' => 'O nome deve ter pelo menos 1 caractere.',
        ]);

        $name = $validated['name'];
        $characters = $this->disneyApi->searchCharacters($name);

        if (empty($characters)) {
            return Response::text("Nenhum personagem encontrado com o nome '{$name}'.");
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        return Response::structured([
            'total' => count($formattedCharacters),
            'query' => $name,
            'characters' => $formattedCharacters,
        ]);
    }
}
