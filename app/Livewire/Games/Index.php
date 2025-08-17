<?php

namespace App\Livewire\Games;

use Flux\Flux;
use Livewire\Component;
use App\Services\GameService;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\Attributes\On;

class Index extends Component

{
    use WithPagination, WithoutUrlPagination;
    public $gameId = null;

    public function getAllGames(GameService $gameService)
    {
        return $gameService->getAllGames()->orderBy('id', 'DESC')->paginate(1);
    }

    /**
     * Function: refreshGameListing
     * 
     */
    #[On('refresh-game-listing')]

    public function refreshGameListing(GameService $gameService)

    {
        $this->getAllGames($gameService);
    }

    /**
     * Function: deleteGameConfirmation
     * 
     */
    #[On('delete-game')]
    public function deleteGameConfirmation($id)
    {
        $this->gameId = $id;
    }

    /**
     * Function: deleteGame
     */
    public function deleteGame(GameService $gameService) 
    {
        if($this->gameId) {
            $gameService->deleteGame($this->gameId);
        }

        $this->dispatch('flash', [
            'message' => 'Game deleted successfully',
            'type' => 'success',
        ]);

        $this->dispatch('$refresh');

        Flux::modal('delete-game')->close();
    }

    public function render(GameService $gameService)
    {
        $games= $this->getAllGames($gameService);
        return view('livewire.games.index',compact('games'));
    }
}
