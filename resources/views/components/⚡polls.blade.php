<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Poll;
use App\Models\Option;

new class extends Component
{
    public $polls;


    #[On('pollCreated')] 
    public function mount()
    {
        $this->polls = Poll::with('options.votes')->latest()->get();
    }

    public function vote(Option $option)
    {
            $option->votes()->create();
    }
};
?>

<div>
    @forelse ($polls as $poll)
        <div class="mb-4">
            <h3 class="mb-4 text-xl font-semibold">{{ $poll->question }}</h3>
                @foreach ($poll->options as $option)
                    <div class="flex items-center mt-2">
                        {{ $option->option_text }} ({{$option->votes->count()}})
                        <button wire:click="vote({{ $option->id }})" class="btn">Vote</button>
                    </div>
                @endforeach
            </ul>
        </div>
    @empty
        <div class="text-grey-500">No polls available.</div>
    @endforelse
</div>