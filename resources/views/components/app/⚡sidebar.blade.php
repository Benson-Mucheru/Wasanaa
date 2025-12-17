<?php

use Livewire\Component;
use App\Models\Artist;

new class extends Component {
    public Artist $artist;

    public function mount($artist_id)
    {
        $this->artist = Artist::findOrFail($artist_id);
    }
};
?>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <flux:sidebar class="w-64 bg-gray-900 p-6 text-white" collapsible sticky>
        <flux:sidebar.collapse
            class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        <flux:avatar circle class="mx-auto h-auto w-full" src='{{ $artist->avatar }}'>
        </flux:avatar>

        <flux:heading class="text-center" level="1" size="xl">{{ $artist->name }}</flux:heading>

        <flux:sidebar.nav class="flex flex-col space-y-4">
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/dashboard/{{ $artist->id }}" wire:navigate>
                <div class="flex items-center gap-2 text-sm">
                    <x-icon.file-up />
                    <p class="text-sm">Dashboard</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/upload_music/{{ $artist->id }}"
                wire:navigate>
                <div class="flex items-center gap-2 text-sm">
                    <x-icon.file-up />
                    <p class="text-sm">Upload
                        Music</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/my_music/{{ $artist->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.list-music />
                    <p>My Music</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/earnings/{{ $artist->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.dollar-sign />
                    <p>Earnings</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/fans/{{ $artist->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.person-standing />
                    <p>Fans</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/profile/{{ $artist->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.user-pen />
                    <p>Profile</p>
                </div>
            </flux:sidebar.item>
        </flux:sidebar.nav>

    </flux:sidebar>

    <!-- Main Content -->
    <div>
        {{ $slot }}
        @persist("music-player")
            <x-app.player />
        @endpersist
    </div>

</div>
