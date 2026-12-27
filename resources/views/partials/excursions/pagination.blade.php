@if ($paginator->hasPages())
  <nav class="pager" aria-label="{{ __('Pagination des excursions') }}">
    @if ($paginator->onFirstPage())
      <span class="disabled" aria-disabled="true"><svg class="ic w-4 h-4 rotate-90"><use href="#i-chev"/></svg></span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" data-page="{{ $paginator->currentPage() - 1 }}" aria-label="{{ __('Page précédente') }}"><svg class="ic w-4 h-4 rotate-90"><use href="#i-chev"/></svg></a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="disabled" aria-disabled="true">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="active" aria-current="page">{{ $page }}</span>
          @else
            <a href="{{ $url }}" data-page="{{ $page }}" aria-label="Page {{ $page }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" data-page="{{ $paginator->currentPage() + 1 }}" aria-label="{{ __('Page suivante') }}"><svg class="ic w-4 h-4 -rotate-90"><use href="#i-chev"/></svg></a>
    @else
      <span class="disabled" aria-disabled="true"><svg class="ic w-4 h-4 -rotate-90"><use href="#i-chev"/></svg></span>
    @endif
  </nav>
@endif
