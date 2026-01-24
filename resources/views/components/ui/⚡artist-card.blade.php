<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Artist;

new class extends Component
{
    public Artist $artist;

    #[Computed]
    public function mount($id){
        return $this->artist = Artist::findOrFail($id);
    }
};
?>


<div class="group relative">
                <a href="/artist/{{ $this->artist->id }}" wire:navigate>
                <div class="rounded-lg p-4 hover:bg-gray-500/10">
                    <flux:avatar circle class="mx-auto h-40 w-40 min-w-20"
                        src='{{ $this->artist->avatar ?? asset("storage/img/test.jpg") }}' />
                    <flux:text class="text-center" size="xl">{{ $this->artist->name }}</flux:text>
                    
                </div>
            </a>
    <button
        class="not-lg:opacity-100 transition-hover transition-hover absolute bottom-12 right-3 opacity-0 duration-300 group-hover:bottom-14 group-hover:opacity-100"
        type="button" x-data
        x-on:click="$store.player.playAll('{{ $this->artist->id }}', @js($this->artist->tracks))"><flux:icon.play-circle
        class="text-accent-content size-14" variant="solid"
                            x-bind:class="$store.player.currentArtistId != '{{ $this->artist->id }}' || $store.player.on ? 'block' :
                                'hidden'" />
                        <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                            x-bind:class="$store.player.currentArtistId == '{{ $this->artist->id }}' && !$store.player.on ? 'block' :
                                'hidden'"
                            x-cloak />
    </button>
</div>

            