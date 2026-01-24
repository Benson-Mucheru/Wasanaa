{{-- Mobile Player Info --}}
<div x-data x-transition class="text-center lg:hidden -mt-30 h-dvh flex justify-center items-center" x-cloak x-show="$store.player.mobilePlayer">
    <div class="space-y-4">
            <flux:icon.x-mark @click="$store.player.mobilePlayer = false" />
        <img class="mx-auto shadow-2xl size-80 rounded-md object-cover" x-bind:src="assetBase + $store.player.currentCover"
            x-data="{ assetBase: '{{ asset(`/`) }}' }">
        </img>
        <flux:heading level="2" size="xl" x-text="$store.player.currentSongName"></flux:heading>
        <flux:text size="lg" x-text="$store.player.currentArtist"></flux:text>
    </div>
</div>