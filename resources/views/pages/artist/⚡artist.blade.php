<?php

use Illuminate\Support\Collection;
use Livewire\Component;
use App\Models\Artist;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('layouts.music-player')] class extends Component {
    use WithPagination;

    #[Computed]
    public Artist $artist; //Bounded from the route

    public Collection $artists;

    public function loadMore()
    {
        dd($this->artist->tracks);
    }

    public function download($path, $name)
    {
        return response()->download($path, $name);
    }

    public function render()
    {
        return $this->view()->title($this->artist->name . " | Msani");
            
    }
};
?>

<div x-data="{about: false, aboutToggle(){this.about = !this.about}}">
    {{-- Hero --}}
    <div class="flex" x-show="!$store.player.mobilePlayer" x-transition>
        <div class="w-full transition-all">
            <div class="flex items-center gap-8 bg-orange-100/10 p-4">
                <flux:avatar circle class="h-60 w-60 min-w-20 shadow-2xl"
                             src='{{ $this->artist->avatar ?? asset("storage/img/test.jpg") }}'/>
                <h1 class="text-8xl font-black">{{ $this->artist->name }}</h1>
            </div>

            {{-- Play/Shuffle/Follow --}}
            <div class="my-2 flex items-center gap-2">
                {{-- Play/Pause Btn --}}
                @if(count($this->artist->tracks))
                    <button type="button" @click="aboutToggle()" x-data
                            x-on:click="$store.player.playAll('{{ $this->artist->id }}', @js($this->artist->tracks))" >
                        <flux:icon.play-circle class="text-accent-content size-14" variant="solid"
                                               x-bind:class="$store.player.currentArtistId != '{{ $this->artist->id }}' || $store.player.on ? 'block' :
                    'hidden'"/>
                        <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                                                x-bind:class="$store.player.currentArtistId == '{{ $this->artist->id }}' && !$store.player.on ? 'block' :
                    'hidden'"
                                                x-cloak/>
                    </button>
                @else
                    <button type="button" @click="aboutToggle()" >
                        <flux:icon.play-circle class="text-accent-content size-14" variant="solid"/>
                @endif

                {{-- Shuffle Btn --}}
                <button :class="$store.player.shuffle && `text-accent-content`" @click="$store.player.shuffleToggle()"
                        style="line-height: 0" type="button" x-data>
                    <x-icon.shuffle class="size-6"/>
                    <p x-cloak x-show="$store.player.shuffle">.</p>
                </button>

                {{-- Follow Btn --}}
                <x-button.white-outline class="text-sm font-bold">Follow</x-button.white-outline>
            </div>

            {{-- Popular --}}
            <flux:heading class="my-2" level="2" size="xl">Popular</flux:heading>
            @if (count($this->artist->tracks) > 0)
                @island(name: "tracks")
                    @placeholder
                        @foreach ($this->artist->tracks as $track)
                            <flux:skeleton animate="pulse" class="h-14 my-2" />
                        @endforeach
                    @endplaceholder
                @foreach ($this->artist->tracks as $index => $track)
                    <div :key="{{ $track->id }}"
                         class="group flex items-center justify-between rounded-lg px-4 py-2 hover:bg-gray-500/10"
                         x-data="{ on: true, toggle() { this.on = !this.on } }" @click="$store.player.updatePlayer(@js($this->artist->tracks), {{ $index }})">
                        <div class="flex items-center gap-2">
                        <span class="relative">
                            {{-- Number/Play/Pause --}}
                            <p :class="$store.player.currentId == '{{ $track->id }}' && 'text-accent-content'"
                               class="pr-2 text-sm group-hover:opacity-0">{{ $index + 1 }}</p><button
                                
                                {{-- x-data="popular" --}}
                                class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100"
                                type="button" x-data="{ playing: false }">
                                <flux:icon.play variant="solid"
                                                x-show="$store.player.currentPlaying != '{{ $track->id }}'"/>

                                <flux:icon.pause variant="solid" x-cloak
                                                 x-show="$store.player.currentPlaying == '{{ $track->id }}'"/>
                            </button>
                        </span>
                            {{-- Cover Image --}}
                            <flux:avatar src="{{ asset($track->cover_art_url) }}"/>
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

            {{--Other artists--}}
            {{-- <div class="grid grid-cols-2 gap-4 lg:grid-cols-5 mt-4">
                @foreach ($artists as $art)
                    <div class="group relative">
                        <a href="/artist/{{ $art->id }}" wire:navigate>
                        <div class="rounded-lg p-4 hover:bg-gray-500/10">
                            <flux:avatar circle class="mx-auto rounded-full h-1/2 w-full max-w-40"
                                         src='{{ $art->avatar ?? asset("storage/img/test.jpg") }}'/>
                            <flux:text class="text-center" size="xl">{{ $art->name }}</flux:text>
                        </div>
                    </a>
                    @if(count($art->tracks) > 0)
                                <button
                                    class="transition-hover transition-hover absolute bottom-12 right-3 opacity-0 duration-300 group-hover:bottom-14 group-hover:opacity-100"
                                    type="button" x-data
                                    x-on:click="$store.player.playAll('{{ $art->id }}', @js($art->tracks))">
                                    <flux:icon.play-circle
                                        class="text-accent-content size-14" variant="solid"
                                        x-bind:class="$store.player.currentArtistId != '{{ $art->id }}' || $store.player.on ? 'block' :
                                'hidden'"/>
                                    <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                                                            x-bind:class="$store.player.currentArtistId == '{{ $art->id }}' && !$store.player.on ? 'block' :
                                'hidden'"
                                                            x-cloak/>
                                </button>
                            @else
                                <button
                                    class="transition-hover transition-hover absolute bottom-12 right-3 opacity-0 duration-300 group-hover:bottom-14 group-hover:opacity-100"
                                    type="button" x-data>
                                    <flux:icon.play-circle
                                        class="text-accent-content size-14" variant="solid"
                                        x-bind:class="$store.player.currentArtistId != '{{ $art->id }}' || $store.player.on ? 'block' :
                                'hidden'"/>
                                    <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                                                            x-bind:class="$store.player.currentArtistId == '{{ $art->id }}' && !$store.player.on ? 'block' :
                                'hidden'"
                                                            x-cloak/>
                                </button>
                            @endif
                    </div>
                @endforeach
            </div> --}}
        </div>

        {{--About artist--}}
        <div class="overflow-hidden w-1/4 p-2 transition-all invisible opacity-0" x-cloak :class="about ? 'w-1/4 visible opacity-100' : 'w-[0%] invisible opacity-0'">
            <div class="flex justify-end">
                <flux:icon.x-mark @click="about = false"/>
            </div>
            <flux:heading level="2" size="xl">About Artist</flux:heading>
            <flux:heading level="3" x-text="$store.player.currentArtist"></flux:heading>
            <flux:text class="wrap-anywhere">
                lasjkjfkjskjkfjskjfjjkjkfjkjskfjskdjfksjfksjkdjfksjfdjfkkkdfkjdkjfkdjksjkfjlsjfksjlfjdlkjflkjskjfkdjkfldjlfdjkfjdjfdjlfjlfjd
            </flux:text>
        </div>
    </div>
</div>
