<?php

use Livewire\Component;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return $this->redirect("/", navigate: true);
    }
};
?>

<flux:header container>

    <flux:sidebar.toggle class="lg:hidden" icon="bars-3" inset="left" />
    <flux:brand href='/' name='Wasanaa' wire:navigate>
        <x-slot name='logo'>
            <flux:icon.bolt></flux:icon.bolt>
        </x-slot>
    </flux:brand>

    <flux:spacer></flux:spacer>

    <flux:navbar>
        @guest
            <flux:navbar.item href='#'>Artist</flux:navbar.item>
            <flux:navbar.item href='#'>Fan</flux:navbar.item>
        @endguest

        @auth("artist")
            <flux:navbar.item>
                <flux:button :loading="false" wire:click='logout'>Logout</flux:button>
            </flux:navbar.item>
        @endauth
    </flux:navbar>
</flux:header>
