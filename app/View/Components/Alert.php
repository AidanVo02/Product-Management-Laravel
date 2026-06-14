<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;

class Alert extends Component
{
    public string $type;

    /**
     * @var string|array<int, string>|Arrayable<int, string>|Collection<int, string>|ViewErrorBag|null
     */
    public string|array|Arrayable|Collection|ViewErrorBag|null $message;

    /**
     * @param string $type
     * @param string|array<int, string>|Arrayable<int, string>|Collection<int, string>|ViewErrorBag|null $message
     */
    public function __construct(string $type = 'info', string|array|Arrayable|Collection|ViewErrorBag|null $message = null)
    {
        $this->type = $type;
        $this->message = $message;
    }

    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
