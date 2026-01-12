<x-table :$headers :$rows filter loading paginate>
    @interact('column_action', $product)
    <x-button color="blue" icon="paper-airplane" wire:click="download({{ $product->code }})" />
    @endinteract
</x-table>
