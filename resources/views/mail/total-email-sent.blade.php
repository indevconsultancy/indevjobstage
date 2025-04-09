@extends('front.layouts.master')
@section('content')
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        @if(session('status'))
        <h4 class="alert alert-warning mt-2 mb-2">{{session('status')}}</h4>
        @endif


<form action="" method="post">
    @csrf

<div class="table-responsive emails-before-sending">
   <!-- <h4 class="counter"><strong> Total Job Alert(s):</strong>&nbsp; {{$job_c}} &nbsp; <strong class="fun"> Total Funding Opportunity(s):</strong>&nbsp; {{$fund_c}} &nbsp; <strong class="fun"> Both Job & Funding Opportunity(s):</strong>&nbsp; {{$both_c}}</h4>-->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Alert Type</th>
                <th>Sent to</th>
                <th>Total</th>
                <th><input type="checkbox" class="select-all" id="select-all"> (Select All)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($all_emails as $email)
            <tr>
                <td>{{$no++}}</td>
                <td>{{$email['alert_type']}}</td>
                <td>{{$email['email']}}</td>
                <td>{{$email['total']}}</td>
                <td> <input class="checked-skill" type="checkbox" name="check[]" value="{{$email['id']}}" id="checkbox"> </td>
            </tr>
            @endforeach
        </tbody>
    </table>
<input type="submit" value="Send" class="btn btn-success pull-right">
</div>

</form>
{{-- <a href="{{route('sendmail')}}" class="btn btn-success pull-right">Send</a> --}}
</div>
</div>

<script>
    // Checkbox
    $('#select-all').click(function(event) {
    if(this.checked) {
        // Iterate each checkbox
        $('.checked-skill').each(function() {
            this.checked = true;
        });
    } else {
        $('.checked-skill').each(function() {
            this.checked = false;
        });
    }
});
</script>

@endsection