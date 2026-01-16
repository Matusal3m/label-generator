<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function render(): string
    {
        return <<<'HTML'
        <div class="w-full h-full">
            <aside class="flex justify-center items-center">
                <div class="w-[60vw] p-6">
                    <livewire:products-table />
                </div>
            </aside>
        </div>
        HTML;
    }
}

