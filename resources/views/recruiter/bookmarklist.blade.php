@extends('front.layouts.master')
@section('title')bookmark  list @endsection
@section('content')
<style>
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;"> Jobseekers List</a></li>
         <div>
            <h4 style=" margin-right: 800px;"></h4>
         </div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{url('recuriter_jobseeker_list')}}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li>Bookmark List </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
   <div class="container">
      <div class="row">
         <div class="col-md-11 mt-2">
            <div class="ijobs_listing_left_sidebar_wrapper_new">
               <div class="ijobs_listing_left_sidebar_wrapper_book">
                  <table class="table-bordered payment-table table_book mb-5">
                     <thead >
                        <tr>
                           <th>Date</th>
                           <th>Post/ Bookmark</th>
                           <th>Number of Count</th>
                        </tr>
                     </thead>
                     <tbody id="hideshow">
                        @foreach ($bookmark as $bookmarks)  
                        <tr>
                           <td>{{date("d M Y",strtotime($bookmarks->last_date))}}</td>
                           <td>{{$bookmarks->bookmark_title}}</td>
                           <td><a href="{{url('bookmarklistbyrecruiter')}}/{{Auth::user()->id}}/{{$bookmarks->bookmark_title}}" style="color:#3740FF !important; text-align: center !important">{{$bookmarks->total_count}}</a></td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<script>
   function openModal(date,jobseekers_id,skill_id){
          // alert(date);
          // alert(jobseekers_id);
          // alert(skill_id);
          $("#jobseekers_id").attr("value",val);
   
        $.ajax({
             url:"{{ url('getjobseekerbybookmark') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseekers_id:jobseekers_id,date:date,skill_id:skill_id},
             success:function(response) {
                  //  alert(response);
                  //console.log(response);
                 $('#jobseekerId').html(response);
         }      
         });
   
    }
</script>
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
@endsection
