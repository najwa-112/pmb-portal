@props(['items' => []])

<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-[12px] text-ink-muted">
    @foreach ($items as $index => $item)
        @if($index > 0)
            <span aria-hidden="true">/</span>
        @endif
        @if(isset($item['href']))
            <a href="{{ $item['href'] }}" class="hover:text-navy hover:underline">{{ $item['label'] }}</a>
        @else
            <span class="text-navy font-semibold" aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
