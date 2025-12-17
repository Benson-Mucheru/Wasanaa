<div {{ $attributes }}
    class="z-2 {{-- left-0 right-0 --}} fixed bottom-0 flex w-full items-center justify-between overflow-y-scroll bg-black p-2 transition-colors duration-200"
    wire:scroll x-data>
    {{-- Info --}}

    <div class="w-50 flex items-center gap-4">
        <img class="size-14 rounded-md object-cover" x-bind:src="assetBase + $store.player.currentCover"
            x-data="{ assetBase: '{{ asset(`/`) }}' }">
        </img>

        <div class="">
            <flux:heading x-text="$store.player.currentSongName"></flux:heading>
            <flux:text x-text="$store.player.currentArtist"></flux:text>
        </div>
    </div>

    {{-- Player --}}
    <div class="w-1/2">
        <div class="mx-auto flex items-center justify-center space-x-4 text-center">
            {{-- Shuffle --}}
            <button :class="$store.player.shuffle && `text-accent-content`" @click="$store.player.shuffleToggle()"
                style="line-height: 0" type="button" x-data><x-icon.shuffle class="size-4" />
                <p x-cloak x-show="$store.player.shuffle">.</p>
            </button>
            {{-- Previous --}}
            <button class="amplitude-prev" type="button"><x-icon.skip-back class="text-white"
                    variant="mini" /></button>

            {{-- Play/Pause --}}
            <button @click="$store.player.playPause()" type="button" x-data>
                <flux:icon.play-circle class="size-10" variant="solid" x-show="$store.player.on" />
                <flux:icon.pause-circle class="size-10" variant="solid" x-cloak x-show="!$store.player.on" />
            </button>

            {{-- Next --}}
            <button class="amplitude-next" type="button"><x-icon.skip-forward variant="mini" />
            </button>

            {{-- Repeat --}}
            <button :class="$store.player.repeat && `text-accent-content`" @click="$store.player.repeatToggle()"
                style="line-height: 0" type="button" x-data><x-icon.repeat class="size-4" />
                <p x-cloak x-show="$store.player.repeat">.</p>
            </button>
        </div>

        {{-- Progress Bar --}}
        <div class="flex items-center gap-2">
            <span class="amplitude-current-time pb-1">--:--</span>
            <input class="amplitude-song-slider h-1 w-full rounded-full bg-white/50" type="range"
                x-bind:value="$store.player.currentSongPlayedPercentage">
            <span class="amplitude-duration-time pb-1">--:--</span>
        </div>
    </div>

    {{-- Controls --}}
    <div class="flex items-center gap-2">
        <x-icon.volume-2 />
        <input class="amplitude-volume-slider h-1 w-1/2 rounded-full bg-white/50" type="range">
    </div>
</div>
