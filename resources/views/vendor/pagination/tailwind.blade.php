@if ($paginator->hasPages())
<div class="pagination-box">
    <div>
        <h5>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage()}} </h5>
    </div>
    <div>
        <ul>
            @if ($paginator->onFirstPage())
            <li><a class="button secondary url owl_nav disabled" href="#"><i class="fa fa-angle-left"></i></a></li>
            
            @else   
            <li><a class="button secondary url owl_nav" href="{{ $paginator->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a></li>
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
            <li><a class="button secondary owl_nav" href="{{ $paginator->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a></li>
      
    @else
       
        <li><a class="button secondary owl_nav" href="#"><i class="fa fa-angle-right"></i></a></li>
    @endif
        </ul>
    </div>
</div>
@endif
