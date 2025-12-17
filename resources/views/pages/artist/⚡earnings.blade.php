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
            ->title($this->artist->name . " | Earnings")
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
        <a class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
            Upload New Track
        </a>
        <a
            class="rounded-lg bg-gray-200 px-6 py-3 font-semibold hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600">
            View Earnings
        </a>
    </div>
</livewire:app.sidebar>
