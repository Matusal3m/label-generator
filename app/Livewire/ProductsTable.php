<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsTable extends Component
{
    use WithPagination;

    public ?string $search = null;
    public ?int $quantity = 10;

    public function render(): View
    {
        $data = [
            'headers' => [
                ['index' => 'code', 'label' => 'Código'],
                ['index' => 'name', 'label' => 'Nome'],
                ['index' => 'price', 'label' => 'Preço'],
                ['index' => 'unit', 'label' => 'Unidade'],
            ],
            'rows' => Product::query()
                ->when(
                    $this->search,
                    function(Builder $query) {
                        return $query->where('name', 'like', "%{$this->search}%");
                    })
                ->paginate($this->quantity)
                ->withQueryString()
        ];

        return view('livewire.products-table', $data);
    }
}

