<div class="col-md-12">
    {{-- <div class="side-carousel"> --}}
    @forelse($pjobs as $pjob)
    <div>
        <a href="{{ route('jobdetails',$pjob->slug) }}">
            <div class="job-list premium">
                <div class="job-img">
                    <div>
                        <img src="{{ asset('storage')}}/organization/{{ $pjob->Organization->logo }}" alt="Logo" />
                    </div>
                </div>
                <div class="job-data">
                    <h4>{{ $pjob->title }}</h4>
                    <p>{{ $pjob->Organization->name }}, {{ $pjob->State->name }}, {{ $pjob->Country->name }}</p>
                </div>
            </div>
        </a>
    </div>
    @empty

    @endforelse
    {{-- </div> --}}


</div>