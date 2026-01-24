<flux:header container>
    <flux:brand href='/' name='Wasanaa' wire:navigate>
        <x-slot name='logo'>
            <flux:icon.bolt></flux:icon.bolt>
        </x-slot>
    </flux:brand>

    <flux:spacer></flux:spacer>

    <flux:navbar>
        @guest
            <flux:navbar.item href='/artist/login/back' wire:navigate>Artist</flux:navbar.item>
            <flux:separator vertical></flux:separator>
            <flux:navbar.item href='#'>Fan</flux:navbar.item>
        @endguest
    </flux:navbar>
</flux:header>