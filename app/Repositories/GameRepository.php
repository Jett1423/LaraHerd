<?php

namespace App\Repositories;

use App\Models\Game;

class GameRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Save game.
     * @param array $gameRequest
     */

    public function saveGame($gameRequest)
    {
        return Game::create($gameRequest);
    }


    /**
     * Check if there is a game name already in use. If there is then increment
     */

    public function slugExists($slug)
    {
        return Game::where('slug', $slug)->exists();
    }

    /**
     * Get the game query.
     */

    public function getGameQuery()
    {
        return Game::query();
    }
}
