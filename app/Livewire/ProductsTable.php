<?php

namespace App\Livewire;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Livewire\Component;
use Livewire\WithPagination;
use App\HtmlTemplate\ProductLabel;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
                ['index' => 'action'],
            ],
            'rows' => Product::query()
                ->when(
                    $this->search,
                    function (Builder $query) {
                        return $query->where('name', 'like', "%{$this->search}%");
                    }
                )
                ->paginate($this->quantity)
                ->withQueryString()
        ];

        return view('livewire.products-table', $data);
    }

    public function download(string $code)
    {
        $product = Product::query()->findOrFail($code);

        $productLabel = new ProductLabel(
            $product->attributesToArray()
        );

        $pdf = Pdf::loadHTML($productLabel->content());

        $pdf->setPaper([0, 0, 141.73, 85.04]);

        return response()->streamDownload(
            function () use ($pdf) {
                echo $pdf->stream();
            },
            $this->generateProductFilename($product->name)
        );
    }

    private function generateProductFilename(string $name): string
    {
        return str_replace(' ', '_', strtolower($name)) . '.pdf';
    }
}
