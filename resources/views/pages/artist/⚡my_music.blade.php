<?php

use Livewire\Component;
use App\Models\Artist;
use App\Models\Music;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;

new #[Layout('layouts.side-nav')] class extends Component {
    public Artist $artist;

    #[Computed]
    public function mount($id)
    {
        Gate::authorize("artist-id", $id);
        return $this->artist = Artist::findOrFail($id);  
    }

    public function render()
    {
        return $this->view()
            ->title($this->artist->name . " | My Music");
    }
};
?>

<flux:main>
    <div x-show="!$store.player.mobilePlayer">
        <h1 class="mb-6 text-3xl font-bold">Welcome, {{ $this->artist->name }} 👋</h1>

    @if (count($this->artist->tracks) > 0)
        <div class="relative" x-show="!$store.player.mobilePlayer">
            @island(lazy: true)
            @placeholder
                @foreach ($this->artist->tracks as $track)
                    <flux:skeleton animate="pulse" class="h-14 my-2" />
                @endforeach
            @endplaceholder
            @foreach ($this->artist->tracks as $index => $track)
                <div :key="{{ $track->id }}"
                    class="group flex items-center justify-between rounded-lg px-4 py-2 hover:bg-gray-500/10"
                    x-data="{ on: true, toggle() { this.on = !this.on } }">
                    <div class="flex items-center gap-2">
                        <span class="relative">
                            {{-- Number/Play/Pause --}}
                            <p :class="$store.player.currentId == '{{ $track->id }}' && 'text-accent-content'"
                                class="pr-2 text-sm group-hover:opacity-0">{{ $index + 1 }}</p><button
                                @click="$store.player.updatePlayer(@js($this->artist->tracks), {{ $index }})"
                                {{-- x-data="popular" --}}
                                class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100"
                                type="button" x-data="{ playing: false }">
                                <flux:icon.play variant="solid"
                                    x-show="$store.player.currentPlaying != '{{ $track->id }}'" />

                                <flux:icon.pause variant="solid" x-cloak
                                    x-show="$store.player.currentPlaying == '{{ $track->id }}'" />
                            </button>
                        </span>
                        {{-- Cover Image --}}
                        <flux:avatar src="{{ asset($track->cover_art_url) }}" />
                        {{-- Track Name --}}
                        <p :class="$store.player.currentId == '{{ $track->id }}' && 'text-accent-content'"
                            class="text-sm">{{ $track->name }}</p>
                    </div>
                </div>
            @endforeach
        @endisland
        </div>  
    @endif
    </div>
</flux:main>
