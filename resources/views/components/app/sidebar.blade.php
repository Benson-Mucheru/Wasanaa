<div class="flex min-h-screen">
    <!-- Sidebar -->
    <flux:sidebar class="w-64 bg-gray-900 p-6 text-white" collapsible sticky>
        <flux:sidebar.collapse
            class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        <flux:avatar circle class="mx-auto h-40 w-full" {{-- src='{{ $this->artist->avatar }}' --}}>
        </flux:avatar>

        <flux:heading class="text-center" level="1" size="xl">{{ Auth::guard('artist')->user()->name }}</flux:heading>

        <flux:sidebar.nav class="flex flex-col space-y-4">
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/dashboard/{{ Auth::guard('artist')->user()->id }}" wire:navigate>
                <div class="flex items-center gap-2 text-sm">
                    <x-icon.file-up />
                    <p class="text-sm">Dashboard</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/upload_music/{{ Auth::guard('artist')->user()->id }}"
                wire:navigate>
                <div class="flex items-center gap-2 text-sm">
                    <x-icon.file-up />
                    <p class="text-sm">Upload
                        Music</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/my_music/{{ Auth::guard('artist')->user()->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.list-music />
                    <p>My Music</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/earnings/{{ Auth::guard('artist')->user()->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.dollar-sign />
                    <p>Earnings</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/fans/{{ Auth::guard('artist')->user()->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.person-standing />
                    <p>Fans</p>
                </div>
            </flux:sidebar.item>
            <flux:sidebar.item class="hover:text-indigo-400" href="/artist/profile/{{ Auth::guard('artist')->user()->id }}" wire:navigate>
                <div class="flex items-center gap-2">
                    <x-icon.user-pen />
                    <p>Profile</p>
                </div>
            </flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar>
</div>