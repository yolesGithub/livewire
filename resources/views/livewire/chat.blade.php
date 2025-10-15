<div>
    <h1>{{ $id }} </h1>
    <h1>message from backend: {{ $message }} </h1>
    {{-- <button wire:click="changeMessage('hello from livewire')">Click Me!</button> --}}
    <input type="text" name="message" id="message" wire:model.live="message" class="p-2 border border-black" />
</div>
