@if ($paginator->hasPages())
<div class="pagination-area mb-25">
    <ul>
        @if ($paginator->onFirstPage())
        <li><a href="#"><i class="fa fa-angle-left" aria-hidden="true"></i></a></li>
        @else   
        <li><a href="{{ $paginator->previousPageUrl() }}"><i class="fa fa-angle-left" aria-hidden="true"></i></a></li>
        @endif

        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                    <li class="active"><a class="button secondary owl_nav active" href="{{ $url }}">{{ $page }}</a></li>
                    
                    @else
                    <li><a class="button secondary owl_nav" href="{{ $url }}">{{ $page }}</a></li>
                        
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
         <li><a href="{{ $paginator->nextPageUrl() }}"><i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
@else
<li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
@endif

       
    </ul>
</div>
@endif