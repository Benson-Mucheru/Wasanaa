<?php

use Livewire\Component;
use App\Models\Artist;
use Illuminate\Support\Facades\Gate;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use App\Models\Music;
use Illuminate\Support\Facades\Auth;
use App\Jobs\MusicUpload;
use Livewire\Attributes\Layout;

new #[Layout('layouts.side-nav')] class extends Component {
    use WithFileUploads;

    public Artist $artist;

    #[Validate("required|min:3|max:50")]
    public $title;

    #[Validate("required|file|image|mimes:jpg,png,webp|max:10000")]
    public $image;

    #[Validate("required|file|mimes:mp3|mimetypes:audio/mpeg|max:10000")]
    public $track;

    public function save()
    {
        $attributes = $this->validate();
        if (Music::firstWhere("artist_id", Auth::user()->id) && Music::firstWhere("name", $attributes["title"])) {
            return back()->withInput()->with("track_exists", "The track already exists");
        } else {
            $musicPath = Storage::disk("public")->putFile("music", $attributes["track"]);
            $coverPath = Storage::disk("public")->putFile("cover", $attributes["image"]);

            $track = Music::create([
                "artist_id" => Auth::user()->id,
                "name" => $attributes["title"],
                "artist" => Auth::user()->name,
                "url" => "storage/" . $musicPath,
                "cover_art_url" => "storage/" . $coverPath,
            ]);

            MusicUpload::dispatch($track);

            return $this->redirect("/artist/my_music/" . Auth::user()->id, navigate: true);
        }
    }

    public function mount($id)
    {
        $this->artist = Artist::findOrFail(id: $id);
        Gate::authorize("artist-id", $this->artist->id);
    }

    public function render()
    {
        return $this->view()
            ->title($this->artist->name . " | Upload Music");
    }
};
?>

<flux:main>
    <div x-show="!$store.player.mobilePlayer">
        <flux:heading class="mb-2" level="2" size="xl">Upload New Track</flux:heading>

    <form class="space-y-2" enctype="multipart/form-data" wire:submit='save'>
        <flux:input label='Song title' placeholder='Sela' type="text" wire:model='title'></flux:input>

        <flux:input label='Cover image' type="file" wire:model='image'></flux:input>

        {{-- @if ($image)
            <img alt="" class="w-30" src="{{ $image->temporaryUrl() }}">
        @endif --}}
        <flux:input label='Track' type="file" wire:model='track'></flux:input>
        @if ($track)
            <audio controls src="{{ $track->temporaryUrl() }}"></audio>
        @endif

        @if (session("track_exists"))
            <div class="flex items-center gap-1 text-sm text-red-400">
                <flux:icon.exclamation-triangle class="size-5" variant="solid"></flux:icon.exclamation-triangle>
                <span>{{ session("track_exists") }}</span>
            </div>
        @endif

        <div class="">
            <flux:button href='/artist/dashboard/{{ $artist->id }}' wire:navigate>Cancel</flux:button>
            <flux:button class="mx-auto" color='purple' icon="arrow-down-tray" type="sumbit" variant="primary">
                Upload
            </flux:button>
        </div>
    </form>
    </div>
</flux:main>
