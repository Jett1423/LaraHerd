
<flux:modal name="game-modal" class="md:w-[32rem]">
    <form wire:submit="saveGame" class="space-y-6">
        <div>
            <flux:heading class="font-bold" size="lg">{{$isView ? 'View Game Details' : ($gameId ? 'Update Game' : 'Insert new game')}}</flux:heading>
            <flux:text class="mt-2">Add a new game from the form below.</flux:text>
        </div>

        {{-- game modal form--}}

        <div class="form-group">
            <flux:input :disabled="$isView" wire:model="name" label="Game name" placeholder="Enter the name of the game" />
        </div>


        <div class="form-group">
            <flux:textarea :disabled="$isView" wire:model="description" label="Description" placeholder="Short game description" rows="3" />
        </div>

        <div class="form-group">
            <flux:input :disabled="$isView" wire:model="deadline" type="date" label="Deadline"/>
        </div>


        <div class="form-group">
            <flux:select :disabled="$isView" wire:model="status" label="Status" placeholder="Select a status">
                <flux:select.option value="pending">Pending</flux:select.option>
                <flux:select.option value="in-progress">In-Progress</flux:select.option>
                <flux:select.option value="completed">Completed</flux:select.option>
                <flux:select.option value="cancelled">Cancelled</flux:select.option>
            </flux:select>
        </div>

        <div class="form-group">
            @if(!$isView)
                <flux:input 
                    wire:model="game_logo" 
                    type="file" 
                    label="Game Logo" 
                    accept="image/*"
                />
            @endif

            @if ($game_logo && !$errors->has('game_logo'))
                <img src="{{ $game_logo->temporaryUrl() }}" 
                class="mt-2 w-24 h-24 object-cover rounded border" alt=""/>
            @elseif ($gameId && $existingImage)
                <img src="{{ asset('storage/' . $existingImage) }}" 
                 class="mt-2 w-24 h-24 object-cover rounded border" alt=""/>
            @endif
        </div>

        <div class="flex justify-end pt-4">
            <flux:spacer />

            <flux:modal.close>
                <flux:button variant="danger" class="cursor-pointer">Cancel</flux:button>
            </flux:modal.close>
            
            @if(!$isView)
                <flux:button type="submit" variant="primary" color='indigo' class="cursor-pointer ms-2">{{ $gameId ? 'Update Game' : 'Save Game' }}</flux:button>
            @endif
        </div>
    </form>
</flux:modal>




