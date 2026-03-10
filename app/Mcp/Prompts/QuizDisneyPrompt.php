<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Prompts\Prompt;
use Laravel\Mcp\Attributes\Name;
use Laravel\Mcp\Attributes\Description;
use Laravel\Mcp\Tools\Argument;
use Laravel\Mcp\Facades\Response;
use App\Mcp\DisneyApiService;

#[Name('quiz-disney')]
#[Description('Gera um quiz interativo sobre personagens Disney com perguntas baseadas em dados reais da Disney API.')]
class QuizDisneyPrompt extends Prompt
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function arguments(): array
    {
        return [
            new Argument(
                name: 'difficulty',
                description: 'Dificuldade do quiz: easy, medium ou hard',
                required: false
            ),
            new Argument(
                name: 'questions_count',
                description: 'Número de perguntas (padrão: 5)',
                required: false
            ),
        ];
    }

    public function handle(array $arguments): array
    {
        $difficulty = $arguments['difficulty'] ?? 'easy';
        $count = (int) ($arguments['questions_count'] ?? 5);
        $count = max(1, min(10, $count));

        $characters = $this->disneyApi->getRandomCharacters($count * 2);

        if (empty($characters)) {
            return [
                Response::text('Não foi possível obter dados da Disney API para criar o quiz.')->asAssistant()
            ];
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        $prompt = $this->buildQuizPrompt($formattedCharacters, $difficulty, $count);

        return [
            Response::text($prompt)->asAssistant()
        ];
    }

    private function buildQuizPrompt(array $characters, string $difficulty, int $count): string
    {
        $dataJson = json_encode($characters, JSON_UNESCAPED_UNICODE);

        $rules = match($difficulty) {
            'easy' => 'perguntas sobre filmes (films) apenas',
            'medium' => 'perguntas sobre séries de TV (tvShows) e aliados (allies)',
            'hard' => 'perguntas sobre videogames (videoGames) e inimigos (enemies)',
            default => 'perguntas sobre filmes apenas',
        };

        return <<<PROMPT
Com base nos seguintes dados de personagens Disney, crie um quiz interativo com {$count} perguntas de múltipla escolha (4 alternativas: A, B, C, D):

{$dataJson}

Regras:
- Dificuldade: {$difficulty}
- {$rules}
- Inclua o gabarito ao final das perguntas
- Use apenas os dados fornecidos para criar as perguntas

Formato esperado:
1. [Pergunta]
A) [Opção A]
B) [Opção B]
C) [Opção C]
D) [Opção D]

Gabarito: [Letra correta]

PROMPT;
    }
}
