<?php

namespace App\Livewire\Games;


use Flux\Flux;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Services\GameService;
use Livewire\Attributes\On;


class FormModal extends Component

{
    use WithFileUploads;

    #[Validate('required|string|max:50')]
    public $name = null;

    #[Validate('required|string|max:255')]
    public $description = null;

    #[Validate('required|string')]
    public $deadline = null;

    #[Validate('required|string')]
    public $status = 'pending';

    #[Validate('nullable|image|max:10000')]
    public $game_logo = null;

    public $gameId = null;
    public $isView = false;
    public $existingImage = null;

    public function saveGame(GameService $gameService)

    {
        $validatedGameRequest = $this->validate();

        if ($this->gameId) {
            $gameService->updateGame($this->gameId, $validatedGameRequest);
        }else {
            $gameService->saveGame($validatedGameRequest);
        }

        $this->reset();

        $this->dispatch('flash', [
            'message' => 'Successfully',
            'type' => 'success',
        ]);

        $this->dispatch('refresh-game-listing');

        Flux::modal('game-modal')->close();

    }

    #[On('open-game-modal')]
    public function gameDetail($mode, $game = null)
    
    {
        $this->isView = $mode === 'view';

        if ($mode === 'create') {
            $this->isView = false;
            $this->gameId = null;
            $this->existingImage = null;
            $this->reset();
        } else {
            $this->gameId = $game['id'];
            $this->name = $game['name'];
            $this->description = $game['description'];
            $this->deadline = $game['deadline'];
            $this->status = $game['status'];
            $this->existingImage = $game['game_logo'];
        }
    }

    public function render()
    {
        return view('livewire.games.form-modal');
    }
}
