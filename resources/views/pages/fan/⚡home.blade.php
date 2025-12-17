<?php

use Livewire\Component;
use App\Models\Fan;
use App\Models\Artist;
use Livewire\Attributes\Locked;

new class extends Component {
    public Fan $fan;

    #[Locked]
    public $artists;

    public function mount($id)
    {
        $this->fan = Fan::findOrFail(id: $id);
        Gate::authorize("fan-id", $this->fan->id);
        $this->artists = Artist::all();
    }
};
?>

<div>
    <flux:heading level="2" size="xl">Discover new upcoming artist</flux:heading>
    <div class="grid grid-cols-5 gap-4">
        @foreach ($artists as $artist)
            <flux:button class="block border" href="/artist/{{ $artist->id }}">
                <flux:avatar circle class="h-auto w-full"
                    src='{{ $artist->avatar ?? asset("storage/img/output.jpg") }}' />
                <flux:text class="text-center" size="xl">{{ $artist->name }}</flux:text>
            </flux:button>
        @endforeach
    </div>
</div>
