<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Prompts\Prompt;
use Laravel\Mcp\Attributes\Name;
use Laravel\Mcp\Attributes\Description;
use Laravel\Mcp\Tools\Argument;
use Laravel\Mcp\Facades\Response;
use App\Mcp\DisneyApiService;
use Illuminate\Support\Collection;

#[Name('recommend-something')]
#[Description('Recomenda um filme ou série Disney com base no humor e preferências do usuário, usando dados reais da Disney API.')]
class RecommendSomethingPrompt extends Prompt
{
    public function __construct(
        private DisneyApiService $disneyApi
    ) {}

    public function arguments(): array
    {
        return [
            new Argument(
                name: 'mood',
                description: 'Humor atual: happy, sad, adventurous, nostalgic, romantic, etc.',
                required: true
            ),
            new Argument(
                name: 'preference',
                description: 'Preferência: movie, tv_show ou both (padrão: both)',
                required: false
            ),
            new Argument(
                name: 'age_group',
                description: 'Faixa etária: kids, teens, adults ou all (padrão: all)',
                required: false
            ),
        ];
    }

    public function handle(array $arguments): array
    {
        $validated = $arguments['request']->validate([
            'mood' => 'required|string|min:1',
        ], [
            'mood.required' => 'O humor é obrigatório para fazer uma recomendação.',
        ]);

        $mood = $validated['mood'];
        $preference = $arguments['preference'] ?? 'both';
        $ageGroup = $arguments['age_group'] ?? 'all';

        $characters = $this->disneyApi->getRandomCharacters(10);

        if (empty($characters)) {
            return [
                Response::text('Não foi possível obter dados da Disney API. Tente novamente!')->asAssistant()
            ];
        }

        $formattedCharacters = array_map(
            fn($c) => $this->disneyApi->formatCharacter($c),
            $characters
        );

        $allFilms = collect($formattedCharacters)
            ->pluck('films')
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        $allTvShows = collect($formattedCharacters)
            ->pluck('tvShows')
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        $prompt = $this->buildRecommendPrompt($mood, $preference, $ageGroup, $allFilms, $allTvShows);

        return [
            Response::text($prompt)->asAssistant()
        ];
    }

    private function buildRecommendPrompt(string $mood, string $preference, string $ageGroup, array $films, array $tvShows): string
    {
        $filmsJson = json_encode(array_slice($films, 0, 20), JSON_UNESCAPED_UNICODE);
        $tvShowsJson = json_encode(array_slice($tvShows, 0, 20), JSON_UNESCAPED_UNICODE);

        $prefText = match($preference) {
            'movie' => 'apenas filmes',
            'tv_show' => 'apenas séries de TV',
            default => 'filmes e séries de TV',
        };

        $ageText = match($ageGroup) {
            'kids' => 'adequado para crianças',
            'teens' => 'adequado para adolescentes',
            'adults' => 'adequado para adultos',
            default => 'para todas as idades',
        };

        return <<<PROMPT
Com base no humor "{$mood}" e preferências ({$prefText}, {$ageText}), recomendo 2 a 3 opções dos seguintes dados:

FILMES DISNEY:
{$filmsJson}

SÉRIES DE TV DISNEY:
{$tvShowsJson}

Para cada recomendação, inclua:
1. Título do filme ou série
2. Por que combina com o humor {$mood}
3. Personagens marcantes associados
4. Uma frase de encorajamento inspiradora

PROMPT;
    }
}
