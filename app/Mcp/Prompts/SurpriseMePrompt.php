<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Prompts\Prompt;
use Laravel\Mcp\Attributes\Name;
use Laravel\Mcp\Attributes\Description;
use Laravel\Mcp\Tools\Argument;
use Laravel\Mcp\Facades\Response;
use App\Mcp\DisneyApiService;

#[Name('surprise-me')]
#[Description('Surpreenda-me com algo aleatório do universo Disney! Apresenta um personagem de forma divertida com base no seu humor.')]
class SurpriseMePrompt extends Prompt
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function arguments(): array
    {
        return [
            new Argument(
                name: 'mood',
                description: 'Humor desejado: happy, nostalgic, adventurous ou relaxed (padrão: happy)',
                required: false
            ),
        ];
    }

    public function handle(array $arguments): array
    {
        $mood = $arguments['mood'] ?? 'happy';

        $characters = $this->disneyApi->getRandomCharacters(3);

        if (empty($characters)) {
            return [
                Response::text('Não foi possível obter dados da Disney API. Tente novamente!')->asAssistant()
            ];
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        $prompt = $this->buildSurprisePrompt($formattedCharacters, $mood);

        return [
            Response::text($prompt)->asAssistant()
        ];
    }

    private function buildSurprisePrompt(array $characters, string $mood): string
    {
        $charactersJson = json_encode($characters, JSON_UNESCAPED_UNICODE);

        $moodDescription = match($mood) {
            'happy' => 'animado, alegre e cheio de energia',
            'nostalgic' => 'nostálgico, com referências a clássicos da Disney',
            'adventurous' => 'emocionante e cheio de aventura',
            'relaxed' => 'calmo e relaxante',
            default => 'animado e alegre',
        };

        return <<<PROMPT
Escolha UM personagem aleatório dos dados abaixo e apresente-o de forma {$moodDescription}:

{$charactersJson}

Sua apresentação deve incluir:
1. Uma introdução dramática ou divertida
2. Onde o personagem aparece (filmes, séries, jogos)
3. Uma curiosidade interessante sobre o personagem
4. Uma frase mágica icônica da Disney

PROMPT;
    }
}
