<?php

use Livewire\Component;
use App\Models\Artist;
use Illuminate\Support\Facades\Gate;

new class extends Component {
    public Artist $artist;

    public function mount($id)
    {
        $this->artist = Artist::findOrFail(id: $id);
        Gate::authorize("artist-id", $this->artist->id);
    }

    public function render()
    {
        return $this->view()
            ->title($this->artist->name . " | Msani")
            ->layout("layouts.no-header");
    }
};
?>

<livewire:app.sidebar :artist_id="$artist->id">
    <h1 class="mb-6 text-3xl font-bold">Welcome, {{ $artist->name }} 👋</h1>

    <!-- Stats Cards -->
    <div class="mb-10 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-xl bg-white p-6 text-center shadow dark:bg-gray-800">
            <p class="text-gray-500 dark:text-gray-300">Total Tracks</p>
            <p class="text-3xl font-bold">200</p>
        </div>

        <div class="rounded-xl bg-white p-6 text-center shadow dark:bg-gray-800">
            <p class="text-gray-500 dark:text-gray-300">Total Sales</p>
            <p class="text-3xl font-bold">400</p>
        </div>

        <div class="rounded-xl bg-white p-6 text-center shadow dark:bg-gray-800">
            <p class="text-gray-500 dark:text-gray-300">Revenue Earned</p>
            <p class="text-3xl font-bold">KES 2990</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <h2 class="mb-4 text-xl font-semibold">Quick Actions</h2>
    <div class="flex gap-6">
        <flux:button href="/artist/upload_music/{{ $artist->id }}" wire:navigate>Upload New
            Track</flux:button>
        <flux:button href="/artist/earnings/{{ $artist->id }}" wire:navigate>View Earnings</flux:button>
    </div>
</livewire:app.sidebar>
