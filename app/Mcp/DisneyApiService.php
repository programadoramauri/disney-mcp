<?php

namespace App\Mcp;

use Illuminate\Support\Facades\Http;

class DisneyApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.disney.base_url', 'https://api.disneyapi.dev');
    }

    public function searchCharacters(string $name): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/character", [
                'name' => $name,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (\Exception $e) {
            //
        }

        return [];
    }

    public function searchByMovie(string $movie): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/character", [
                'films' => $movie,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (\Exception $e) {
            //
        }

        return [];
    }

    public function searchByTvShow(string $tvShow): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/character", [
                'tvShows' => $tvShow,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (\Exception $e) {
            //
        }

        return [];
    }

    public function searchByVideoGame(string $game): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/character", [
                'videoGames' => $game,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? [];
            }
        } catch (\Exception $e) {
            //
        }

        return [];
    }

    public function getRandomCharacters(int $count = 5): array
    {
        $page = rand(1, 50);

        try {
            $response = Http::get("{$this->baseUrl}/character", [
                'page' => $page,
                'pageSize' => 50,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $characters = $data['data'] ?? [];
                shuffle($characters);
                return array_slice($characters, 0, $count);
            }
        } catch (\Exception $e) {
            //
        }

        return [];
    }

    public function formatCharacter(array $character): array
    {
        return [
            'id' => $character['_id'] ?? $character['id'] ?? null,
            'name' => $character['name'] ?? null,
            'films' => $character['films'] ?? [],
            'tvShows' => $character['tvShows'] ?? [],
            'videoGames' => $character['videoGames'] ?? [],
            'allies' => $character['allies'] ?? [],
            'enemies' => $character['enemies'] ?? [],
            'imageUrl' => $character['imageUrl'] ?? $character['url'] ?? null,
            'sourceUrl' => $character['sourceUrl'] ?? null,
        ];
    }
}
