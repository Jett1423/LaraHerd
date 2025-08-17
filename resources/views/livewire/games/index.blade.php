<div class="p-4">

    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Games Management') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your Games wisely') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="text-end mb-4"> 

        
        <flux:modal.trigger name="game-modal">

            <flux:button wire:click="$dispatch('open-game-modal', {mode: 'create'})" variant="primary" color="indigo" icon="plus-circle" class="cursor-pointer">Add a game</flux:button>
    
        </flux:modal.trigger>

    </div>

    <livewire:games.form-modal />

    {{-- flash message--}}

    <div x-data="{ show: false, message: '', type: '' }" 
         x-init="window.addEventListener('flash', e => {
             const data = e.detail[0]; 
             message = data.message; 
             type = data.type; 
             show = true; 
             setTimeout(() => show = false, 4000);
         });" 
         x-show="show" 
         x-transition 
         class="fixed top-4 right-4 px-4 py-2 rounded-lg shadow-lg text-white z-50 font-medium"
         :class="{
             'bg-emerald-500': type === 'success',
             'bg-red-500': type === 'error',
             'bg-blue-500': type === 'info',
             'bg-yellow-500': type === 'warning'
         }"
         style="display: none;">
        <span x-text="message"></span>
    </div>

    {{-- table for listing --}}
    <div class="overflow-x-auto border rounded-xl shadow-md"> 
        <table class="min-w-full table-auto text-sm text-left"> 
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold border-b">
                <tr>
                    <th class="p-4">#</th>
                    <th class="p-4">Game Name</th>
                    <th class="p-4">Description</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Deadline</th>
                    <th class="px-13 py-4">Logo</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($games as $game)
                <tr class="hover:bg-gray-100 transition">
                    <td class="p-4">{{ $loop->index + 1 }}</td>
                    <td class="p-4">{{ $game->name}}</td>
                    <td class="p-4">{{ $game->description}}</td>
                    <td class="p-4 capitalize">
                        @php
                            $statusColor = match ($game->status) {
                                'pending' => 'bg-yellow-300 text-yellow-800 border border-yellow-500',
                                'in-progress' => 'bg-blue-300 text-blue-800 border border-blue-500',
                                'completed' => 'bg-green-300 text-green-800 border border-green-500',
                                'cancelled' => 'bg-red-300 text-red-800 border border-red-500',

                            }
                        @endphp
                    
                       <span class="px-3 py-1 rounded shadow-sm {{ $statusColor}}">{{ $game->status}} </span>

                       </td>
                    <td class="p-4">{{ $game->deadline }}</td>
                    <td class="p-4">
                        @if($game->game_logo)
                            <img src="{{ asset('storage/'.$game->game_logo) }}" alt="game logo" class="h-18 w-32 rounded border">
                        @endif
                    </td>



                    {{-- actions --}}

                    <td class="p-4">

                    <flux:modal.trigger name="game-modal">

                         <flux:button wire:click="$dispatch('open-game-modal', {mode: 'view', game: {{$game}} })" variant="primary" color="sky" icon="eye" class="cursor-pointer gap-1"></flux:button>
                         <flux:button wire:click="$dispatch('open-game-modal', {mode: 'edit', game: {{$game}} })" variant="primary" color="blue" icon="pencil" class="cursor-pointer"></flux:button>
    
                    </flux:modal.trigger>

                    <flux:modal.trigger name="delete-game">
                        <flux:button wire:click="$dispatch('delete-game', {id: {{$game->id}}})" variant="primary" color="red" icon="trash" class="cursor-pointer"></flux:button>
                    </flux:modal.trigger>

                    </td>

                </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-6 text-center">
                            <flux:text class="flex items-center justify-center text-red-500">
                            <flux:icon.exclamation-triangle class="mr-2" /> No games found!
                            </flux:text>
                        </td>
                    </tr>

                @endforelse
                
            </tbody>

        </table>
    </div>
    {{-- Pagination --}}

    <div class="mt-4">

    {{ $games->links() }}

    </div>


    {{-- Delete confirmation --}}]
    <flux:modal name="delete-game" class="min-w-[25rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Delete game?</flux:heading>

                <flux:text class="mt-2">
                    <p>You're about to delete this game.</p>
                    <p>This action cannot be reversed.</p>
                </flux:text>
            </div>

            <div class="flex gap-2">
                <flux:spacer />

                <flux:modal.close>
                    <flux:button variant="ghost">Cancel</flux:button>
                </flux:modal.close>

                <flux:button wire:click="deleteGame" type="submit" variant="danger">Delete game</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
