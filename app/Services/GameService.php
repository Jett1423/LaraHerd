<?php

namespace App\Services;

use App\Repositories\GameRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class GameService
{
    protected $gameRepository;

    public function __construct(GameRepository $gameRepository)
    {
        $this->gameRepository = $gameRepository;
    }

    /**
     * Save a new game.
     */
    public function saveGame($gameRequest)
    {
        $data = $gameRequest; // could be array or request

        if (!empty($data['game_logo'])) {
            $gameLogo = $data['game_logo'];
            $gameLogoPath = $gameLogo->store('games', 'public');
            $data['game_logo'] = $gameLogoPath;
        }

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        return $this->gameRepository->saveGame($data);
    }

    /**
     * Generate unique slug for a game.
     */
    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while ($this->gameRepository->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get all games query.
     */
    public function getAllGames()
    {
        return $this->gameRepository->getGameQuery();
    }

    /**
     * Update an existing game.
     */
    public function updateGame($gameId, $gameRequest)
    {
        $game = $this->getAllGames()->find($gameId);

        if ($game) {
            if (!empty($gameRequest['game_logo'])) {
                $gameLogo = $gameRequest['game_logo'];
                $gameLogoPath = $gameLogo->store('games', 'public');
                $game->game_logo = $gameLogoPath;

                if($game->game_logo && Storage::exists($game->game_logo)) {

                    Storage::delete($game->game_logo);
                }

                $game->game_logo = $gameLogoPath;

            }

            $game->name = $gameRequest['name'];

            // // only regenerate slug if name changed
             if ($game->isDirty('name')) {
               $game->slug = $this->generateUniqueSlug($gameRequest['name']);
            }
            $game->description = $gameRequest['description'];
            $game->status = $gameRequest['status'];
            $game->deadline = $gameRequest['deadline'];

            return $game->save();
        }

        return false;
    }

    /**
     * Delete a game by ID.
     */
    public function deleteGame($gameId)
    {
        $game = $this->getAllGames()->find($gameId);

        if ($game) {
            return $game->delete();
        }

        return false;
    }
}
