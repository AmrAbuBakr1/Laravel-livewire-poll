<?php

use Livewire\Component;
use App\Models\Poll;
use App\Models\Option;

new class extends Component
{
    public $question;
    public $options = [''];

    protected $rules = [
        'question' => 'required|string|min:3|max:255',
        'options.*' => 'required|string|min:3|max:255',
    ];

    protected $messages = [
        'options.*.required' => 'Each option is required.',
        'options.*.string' => 'Each option must be a string.',
        'options.*.min' => 'Each option must be at least 3 characters.',
        'options.*.max' => 'Each option may not be greater than 255 characters.',
    ];

    public function addOption()
    {
        $this->options[] = '';
    }

    public function removeOption($index)
    {
        unset($this->options[$index]);
        $this->options = array_values($this->options);
    }

    public function createPoll()
    {
        $this->validate();
        session()->flash('message', 'Poll created successfully!');
        $Poll = Poll::create(['question' => $this->question])
                ->options()->createMany(array_map(fn($option) => ['option_text' => $option], $this->options));

        $this->reset();
        $this->dispatch('pollCreated');
        
    }
};
?>

<div>
    <form wire:submit.prevent="createPoll">
        @if (session()->has('message'))
            <div class="mb-4 rounded bg-green-100 p-4 text-green-800">
                {{ session('message') }}
            </div>
        @endif
        <div class="mb-4">
        <label for="question">Question</label>
        <input type="text" id="question" wire:model="question" wire:click="question" required>
        @error('question') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <button type="button" class="btn" wire:click.prevent="addOption">Add Option</button>
        </div>
    
        @foreach ($options as $index => $option)
            <div class="mb-2">
                <label for="option-{{ $index }}">Option {{ $index + 1 }}</label>
                <div class="flex gap-2">
                <input type="text" wire:model="options.{{ $index }}" required>
                <button type="button" class="btn" wire:click.prevent="removeOption({{ $index }})">Remove</button>
                </div>
                @error('options.' . $index) <span class="error">{{ $message }}</span> @enderror
            </div>
        @endforeach
        <button type="submit" class="btn">Create Poll</button>
    </form>
</div>