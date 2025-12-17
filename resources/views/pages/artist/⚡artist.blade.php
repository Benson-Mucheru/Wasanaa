<?php

use Livewire\Component;
use App\Models\Artist;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;
    public Artist $artist;

    public $tracks = [];
    public $trackCount = 5;

    #[Computed]
    public function mount($id)
    {
        $this->artist = Artist::findOrFail($id);
        $this->tracks = $this->artist->tracks::paginate($this->trackCount);
    }

    public function loadMore()
    {
        $this->trackCount++;
    }

    public function download($path, $name)
    {
        return response()->download($path, $name);
    }

    public function render()
    {
        return $this->view()
            ->title($this->artist->name . " | Msani")
            ->layout("layouts.music-player");
    }
};
?>

<div>
    {{-- Hero --}}
    <div class="flex items-center gap-8 bg-orange-100/10 p-4">
        <flux:avatar circle class="h-auto w-1/5 min-w-20 shadow-2xl" src="{{ asset($artist->avatar) }}" />
        <h1 class="text-8xl font-black">{{ $artist->name }}</h1>
    </div>

    {{-- Play/Shuffle/Follow --}}
    <div class="my-2 flex items-center gap-2">
        {{-- Play/Pause Btn --}}
        <button type="button" x-data
            x-on:click="$store.player.playAll('{{ $artist->id }}', @js($tracks))">
            <flux:icon.play-circle class="text-accent-content size-14" variant="solid"
                x-bind:class="$store.player.currentArtistId != '{{ $artist->id }}' || $store.player.on ? 'block' :
                    'hidden'" />
            <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                x-bind:class="$store.player.currentArtistId == '{{ $artist->id }}' && !$store.player.on ? 'block' :
                    'hidden'"
                x-cloak />
        </button>

        {{-- Shuffle Btn --}}
        {{-- <button type="button"><x-icon.shuffle class="size-6 text-white/70" /></button> --}}
        <button :class="$store.player.shuffle && `text-accent-content`" @click="$store.player.shuffleToggle()"
            style="line-height: 0" type="button" x-data><x-icon.shuffle class="size-6" />
            <p x-cloak x-show="$store.player.shuffle">.</p>
        </button>

        {{-- Follow Btn --}}
        <x-button.white-outline class="text-sm font-bold">Follow</x-button.white-outline>
    </div>

    {{-- Popular --}}
    <flux:heading class="my-2" level="2" size="xl">Popular</flux:heading>
    @if (count($tracks) > 0)
        @island(name: "tracks")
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
                    {{-- @if (Auth::guard(name: "artist")->user()->id === $artist->id)
                    @else
                        <button wire:click="download('{{ $track->url }}', '{{ $track->name }}')">
                            <flux:icon.arrow-down-tray class="hidden size-5 group-hover:block" />
                        </button>
                    @endif --}}
                </div>
            @endforeach
        @endisland
        <button class="text-accent-content" wire:click='loadMore' wire:island.append='tracks'>
            loadmore
        </button>
    @endif
</div>

<script></script>
