<?php

use Livewire\Component;
use App\Models\Artist;
use App\Models\Music;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;

new class extends Component {
    public Artist $artist;

    #[Locked]
    public $tracks = [];

    public function mount($id)
    {
        $this->artist = Artist::findOrFail(id: $id);
        Gate::authorize("artist-id", $this->artist->id);
        $this->tracks = $this->artist->tracks;
    }

    public function render()
    {
        return $this->view()
            ->title($this->artist->name . " | My Music")
            ->layout("layouts.no-header");
    }
};
?>

<livewire:app.sidebar :artist_id="$artist->id">
    <h1 class="mb-6 text-3xl font-bold">Welcome, {{ $artist->name }} 👋</h1>

    @if (count($tracks) > 0)
        @island(lazy: true)
            @placeholder
                @foreach ($tracks as $track)
                    <div>Holding</div>
                @endforeach
            @endplaceholder
            @foreach ($tracks as $index => $track)
                <div :key="{{ $track->id }}"
                    class="group flex items-center justify-between rounded-lg px-4 py-2 hover:bg-gray-500/10"
                    x-data="{ on: true, toggle() { this.on = !this.on } }">
                    <div class="flex items-center gap-2">
                        <span class="relative">
                            {{-- Number/Play/Pause --}}
                            <p :class="$store.player.currentId == '{{ $track->id }}' && 'text-accent-content'"
                                class="pr-2 text-sm group-hover:opacity-0">{{ $index + 1 }}</p><button
                                @click="$store.player.updatePlayer(@js($tracks), {{ $index }})"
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
    @endif
</livewire:app.sidebar>
