@php
    use Illuminate\Contracts\Support\Arrayable;
    use Illuminate\Support\Collection;
    use Illuminate\Support\ViewErrorBag;

    $messages = match (true) {
        $message instanceof ViewErrorBag => $message->all(),
        $message instanceof Collection => $message->filter()->values()->all(),
        $message instanceof Arrayable => collect($message->toArray())->filter()->values()->all(),
        is_array($message) => collect($message)->filter()->values()->all(),
        filled($message) => [$message],
        default => [],
    };

    $styles = [
        'success' => 'border-green-200 bg-green-50 text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-200',
        'danger' => 'border-red-200 bg-red-50 text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200',
        'error' => 'border-red-200 bg-red-50 text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200',
        'warning' => 'border-yellow-200 bg-yellow-50 text-yellow-800 dark:border-yellow-500/30 dark:bg-yellow-500/10 dark:text-yellow-200',
        'info' => 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200',
    ];

    $alertClass = $styles[$type] ?? $styles['info'];
@endphp

@if ($messages !== [])
    <div class="rounded-xl border px-4 py-3 text-sm {{ $alertClass }}">
        @if (count($messages) === 1)
            <p>{{ $messages[0] }}</p>
        @else
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($messages as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
