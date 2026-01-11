<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return <<<'HTML'
        <div class="w-full h-full">
            <aside class="flex justify-center items-center">
                <div class="w-[60vw]">
                    <livewire:products-table />
                </div>
            </aside>
        </div>
        HTML;
    }
}
