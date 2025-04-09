<div class="col-md-12">
    {{-- <div class="side-carousel"> --}}
@forelse($pfunding as $pfunding)

        <div>
            <a href="{{ route('fundingdetails',$pfunding->slug) }}">
            <div class="job-list premium">
                <div class="job-img">
                @if($pfunding->Agency->logo)
                    <img src="{{ asset('storage')}}/agency/{{ $pfunding->Agency->logo }}" alt="Logo"/>
                    @endif
                  
                </div>
                <div class="job-data">
                    <h4>{{ $pfunding->title }}</h4>
                    <p>{{ $pfunding->Agency->name }}</p>
                </div>
            </div>
            </a>
        </div>
@empty

@endforelse
    {{-- </div> --}}

    
</div>
