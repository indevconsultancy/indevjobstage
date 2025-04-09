@extends('front.layouts.master')
@section('content')
<style>

</style>
<div class="ijobs_first_sidebar_main_wrapper">  
    <div class="container mt-3">
    	<div class="row">
        	<div class="col-md-12">
            	 <div class="ijobs_filter-box mt-0">
                 	<div class="row">
                            <form method="get">
							<div class="col-md-12">
							<div class="row">
                            <div class="form-group filter-inputs">
                                <div class="col-md-5">
                                    <select class="form-control" name="country"  id="country">
                                        <option value="">Select Country</option>
                                        @foreach($country as $countrydata)
                                        <option value="{{ $countrydata->id }}" 
                                        @if($countrydata->id == request()->get('country'))
                                        selected 
                                        @endif
                                        >{{ $countrydata->name }}</option>
                                       @endforeach
                                      
                                    </select>                                                            
                                </div>
                         
                                <!-- <div>
                                    <select class="form-control" name="theme">
                                        <option value="">Select Thematic Area</option>
                                        @foreach($theme as $categorydata)
                                        <option value="{{ $categorydata->id }}"
                                            @if($categorydata->id == request()->get('theme'))
                                        selected 
                                        @endif
                                            >{{ $categorydata->name }}</option>
                                       @endforeach
                                    </select>                                                            
                                </div> -->
                                <div class="col-md-5">
                                    <select class="form-control" name="work">
                                        <option value="" selected="selected">Select Type of work</option>
                                        @foreach($work as $experiance)
                                      <option value="{{ $experiance->id }}" 
                                        @if($experiance->id == request()->get('work'))
                                        selected 
                                        @endif
                                        >{{ $experiance->name }}</option>
                                     @endforeach   
                                    </select>                                                            
                                </div>
                                <div class="col-md-2">
                                    <input type="submit" value="Search" class="btn btn-primary ">                                                    
                                </div>
                            </div>
							</div>
							</div>
                        </form>
                      
                    </div>
                 </div>
            </div>
        
    	<div class="row">
        	<div class="col-md-9">
            	<!-- <div class="col-md-12" style="text-align: center">
					<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814"
					crossorigin="anonymous"></script>
					unit1
					<ins class="adsbygoogle"
					style="display:inline-block;width:652px;height:76px"
					data-ad-client="ca-pub-7668498691138814"
					data-ad-slot="2595510656"></ins>
					<script>
					(adsbygoogle = window.adsbygoogle || []).push({});
					</script>
				</div> -->
                
                <div class="jobs">
                	<div class="row">
                        <?php
 // print_r($jobs);
 // echo "<pre>";
                        ?>
@forelse($jobs as $job)
                    	<div class="col-md-4">
                        	<a href="{{ route('fundingdetails',$job->slug) }}">
                                <div class="job-box">
                                    <div class="job-data">
                                        <div class="job-top">
                                            <div class="job-img">
                                                @if($job->Agency->logo)
                                                <img src="{{ asset('storage')}}/agency/{{ $job->Agency->logo }}" alt="Logo" style="max-width: max-content; max-height: 100%;"/>
                                                @endif
                                            </div>
                                            <div class="job-txt">
                                            	<h4 style="max-width: 120px;">{{ $job->title }}</h4>
                                                <p style="max-width: 120px;">{{ $job->Agency->name }}</p>
                                            </div>
                                        </div>
                                      
                                       
                                        <p>Type of work: {{ $job->Work->name }}</p>
                                    </div>
                                    <div class="job-footer">
                                    	
                                        <p><span><i class="fa fa-calendar"></i> Last Date: {{ $job->closing_date }}</span> <span></span></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                     @empty
                     <h3> Funding Not Found </h3>
                     @endforelse
                    </div>
                    <div class="row">
                    	<div class="col-md-12">
                            {{ $jobs->appends(request()->except('page'))->links() }}
                        
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
               
            <div class="side-bar">
                	<div class="top-bar">
                    	<h3>Premium Jobs</h3>
                    </div>
                	<div class="row">
                        @includeIf('front.job.paidjob')
                    </div>
                </div>
                <div class="side-bar">
                	<div class="top-bar">
                    	<h3>Premium Fundings</h3>
                    </div>
                	<div class="row">
                        @includeIf('front.funding.paidfunding')
                    </div>
                </div>
            {{-- <div class="side-bar">
                	<div class="top-bar">
                    	<!-- <h3>Latest Articles</h3> -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="article-sld">
                              <!-- Vertical1 -->
                            
                            </div>
                        </div>
                        
                    </div>
                </div> --}}
            	
                <!-- <div class="side-bar">
                	<div class="top-bar">
                    	<h3>Consultants</h3>
                    </div>
                	<div class="row">
                    	<div class="col-md-12">
                        	<div class="side-profile">
                            	<div>
                                	<a href="#">
                                        <div class="job-list profile">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/consultant/1.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Akshay Mishra  </h4>
                                                <p>Since 2001, I carry rich experience of developing and administering....</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                        <div class="job-list profile">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/consultant/3.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Ram Rastogi</h4>
                                                <p>Grounded experience of more than 37 years of Indian Banking and ...</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                        <div class="job-list profile">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/consultant/1.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Akshay Mishra  </h4>
                                                <p>Since 2001, I carry rich experience of developing and administering....</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                        <div class="job-list profile">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/consultant/3.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Ram Rastogi</h4>
                                                <p>Grounded experience of more than 37 years of Indian Banking and ...</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        	
                        </div>
                    </div>
                </div> -->
                
                <div class="side-bar">
                	<div class="top-bar">
                    	<h3>Latest Articles</h3>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="article-sld">
                                @foreach ($popularpost as $popularpostdata) 
                                @php 
                  $posturl1 = "career/".$popularpostdata->StoryType['0']->Type['0']->slug."/".$popularpostdata->slug;
                
                                               @endphp 
                                <div>
                                    <a href="{{ url('/'.$posturl1) }}">
                                        <div class="job-list article">
                                            <div class="job-img">
                                                <div>
                                                    <img src="{{ asset('storage')}}/story/thumbnail/{{ $popularpostdata->thumbnail }}" alt="Logo"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>{{ $popularpostdata->title }} </h4>
                                                <p class="tags">
                                                    <span><i class="fa fa-user"></i></span> {{ $popularpostdata->Author->name }}
                                                    <span><i class="fa fa-calendar"></i></span>  {{ $popularpostdata->created_at }}
                                                </p>
                                                <p>The following article provides some very specific tips for a....</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                               @endforeach
                            </div>
                        </div>
                        
                    </div>
                </div>
                <a href="https://validator.w3.org/check?uri=https://www.indevconsultancy.com/business-development-executive-at-indev.php"  target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" /></a>
            </div>
         </div>
    </div>
    
    
    <div class="container">
    	<div class="row">
        	<div class="col-md-12">
            	<h3 class="sec-heading">Our Partners</h3>
            </div>
            <div class="col-md-12">
            	<div class="partner-carousel owl-carousel owl-theme">
                	<div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/111armani.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111cu.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/2222climate.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111ippf.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111mc.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/111tsp.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111tkcp.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111oi.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/111zoa.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/123456usef.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/2222climate.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                    <div class="partner-box">
                    	<a href="#">
                        	<img src="{{ asset('assets/images/partners/1111ippf.jpg')}}" alt="Logo"/>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
    	<div class="row">
            <div class="col-md-12">
            	<div class="about-box">
                	<div class="row">
                    	<div class="col-md-9">
                        	<h3 class="sec-heading">About Indev Jobs</h3>
                            <p class="text-justify">Indevjobs.org is leading development job portal providing information on jobs in NGOs, International Development Agencies, UN Agency and many other vacancies from Not-For-Profit organization. In addition to its core function of providing job related information, it has dedicated section on career called Career Corner, funding opportunities, Consultant Corner for the consultants and Preferred
Employer.</p>
                            <p class="text-justify">A meaningful and impactful listing of Jobs and funding avenues in development sector across the globe, we strive to bring you value and that is what we are good at. We are proud to claim our portal as indispensable resource for development sector. Consultant Corner creates avenue for the consultant by enabling them create their profile highlighting their skills & area of expertise and area of interest for consultancy. The profiles uploaded by the consultants are seen by empanelled institutions while recruiting consultants.</p>
                            <a class="read-more" href="#">Read More</a>
                        </div>
                    </div>
                	
                </div>
            </div>
        </div>
    </div>
  </div> 
    
<script>
    $(document).ready(function(){
     $("#country").change(function(){
        var country_id = $(this).val();
        $.ajax({
         url:"{{ route('getCountryStateList') }}",
         method:"POST",
         data:{_token:"{{ csrf_token() }}",id:country_id},
         success:function(response) {
           
             $('#state').html(response);
         }      
         });
     });
   });
   </script>

{{-- <script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
@endsection