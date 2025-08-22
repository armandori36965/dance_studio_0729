@props([
    'paginator' => null,
    'size' => 'normal', // sm, normal, lg
    'alignment' => 'left', // left, center, right
    'class' => '',
])

@if ($paginator && $paginator->hasPages())
    @php
        $paginationClass = 'pagination';
        if ($size === 'sm') {
            $paginationClass .= ' pagination-sm';
        }
        if ($size === 'lg') {
            $paginationClass .= ' pagination-lg';
        }

        $alignmentClass = match ($alignment) {
            'center' => 'justify-content-center',
            'right' => 'justify-content-end',
            default => 'justify-content-start',
        };

        if ($class) {
            $paginationClass .= " {$class}";
        }
    @endphp

    <nav aria-label="分頁導航">
        <ul class="{{ $paginationClass }} {{ $alignmentClass }}">
            {{-- 上一頁 --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- 頁碼 --}}
            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $page }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endif
            @endforeach

            {{-- 下一頁 --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>

    {{-- 分頁信息 --}}
    <div class="text-muted mt-2">
        顯示第 {{ $paginator->firstItem() ?? 0 }} 至 {{ $paginator->lastItem() ?? 0 }} 筆記錄，
        共 {{ $paginator->total() }} 筆記錄
    </div>
@endif
