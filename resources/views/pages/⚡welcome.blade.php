<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Artist;

new class extends Component {
    public $artists;
    public $tracks = [];

    public $name = "Ben";

    public function mount()
    {
        $this->artists = Artist::all();
    }

    /* public function getTracks($id){

    }
 */
    public function render()
    {
        return $this->view()->title("Wasanaa");
    }
};
?>

<div class="space-y-4">
    <!-- Hero Section -->
    <section class="px-6 py-20 text-center">
        <h2 class="text-4xl font-extrabold leading-tight">
            Empowering Artists. <span class="text-indigo-600">Delighting Fans.</span>
        </h2>
        <p class="mx-auto mt-4 max-w-xl text-lg">
            Discover fresh music, support your favorite talents, and own tracks forever.
        </p>

        <div class="mt-8 flex justify-center gap-6">
            <flux:button href="/artist/login/back" wire:navigate>I'm an artist</flux:button>

            <flux:button href="/fan/login" wire:navigate>I'm a fan</flux:button>
        </div>
    </section>

    {{-- Artists --}}
    <flux:heading class="mb-4" level="2" size="xl">Discover new upcoming artist</flux:heading>
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ($artists as $artist)
            <a class="group relative" href="/artist/{{ $artist->id }}" wire:navigate>
                <div class="rounded-lg p-4 hover:bg-gray-500/10">
                    <flux:avatar circle class="mx-auto h-auto w-full min-w-20"
                        src='{{ $artist->avatar ?? asset("storage/img/output.jpg") }}' />
                    <flux:text class="text-center" size="xl">{{ $artist->name }}</flux:text>
                    <button
                        class="transition-hover transition-hover absolute bottom-12 right-3 opacity-0 duration-300 group-hover:bottom-14 group-hover:opacity-100"
                        type="button" x-data
                        x-on:click="$store.player.playAll('{{ $artist->id }}', @js($artist->tracks))"><flux:icon.play-circle
                            class="text-accent-content size-14" variant="solid"
                            x-bind:class="$store.player.currentArtistId != '{{ $artist->id }}' || $store.player.on ? 'block' :
                                'hidden'" />
                        <flux:icon.pause-circle class="text-accent-content size-14" variant="solid"
                            x-bind:class="$store.player.currentArtistId == '{{ $artist->id }}' && !$store.player.on ? 'block' :
                                'hidden'"
                            x-cloak />
                    </button>
                </div>
            </a>
        @endforeach
    </div>

    <!-- About Section -->
    <section class="bg-white px-6 py-20 dark:bg-gray-800">
        <div class="mx-auto grid max-w-5xl items-center gap-12 md:grid-cols-2">
            <div>
                <h3 class="mb-4 text-3xl font-bold">What is Soundwave?</h3>
                <p class="text-lg">
                    A platform connecting artists directly with fans.
                    Artists earn more by selling their music straight to listeners,
                    while fans access exclusive releases and limited editions.
                </p>
            </div>
            <img alt="" class="rounded-xl shadow-lg" src="https://via.placeholder.com/500x350">
        </div>
    </section>

    <!-- Features Section -->
    <section class="px-6 py-20">
        <div class="mx-auto max-w-6xl text-center">
            <h3 class="mb-12 text-3xl font-bold">Why Choose Us?</h3>
            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <div class="rounded-xl bg-gray-100 p-6 shadow dark:bg-gray-800">
                    <h4 class="mb-2 text-xl font-semibold">Direct Support</h4>
                    <p>Artists earn up to 90% of every sale—no middlemen.</p>
                </div>
                <div class="rounded-xl bg-gray-100 p-6 shadow dark:bg-gray-800">
                    <h4 class="mb-2 text-xl font-semibold">Exclusive Music</h4>
                    <p>Own unreleased tracks, exclusive drops, and merch bundles.</p>
                </div>
                <div class="rounded-xl bg-gray-100 p-6 shadow dark:bg-gray-800">
                    <h4 class="mb-2 text-xl font-semibold">Built for Africa</h4>
                    <p>Mpesa + mobile-wallet friendly for seamless payments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="bg-indigo-600 px-6 py-20 text-center text-white">
        <h3 class="mb-8 text-3xl font-bold">Loved by Creators & Fans</h3>
        <p class="mx-auto max-w-3xl text-lg italic">
            “Soundwave helped me turn my passion into a career.
            My fans buy directly from me — I feel truly supported.”
            <br> — An Upcoming Kenyan Artist 🎤
        </p>
    </section>
</div>
