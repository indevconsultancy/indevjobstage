@if (\Session::has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style=" min-height: 40px; color: green; font-size: 20px; line-height: 20px; text-align: center; font-weight: 400; /* background: green; */ ">
        
        {{ \Session::get('success') }}
    </div>
    @endif
     @if (\Session::has('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style=" min-height: 40px; color: red; font-size: 20px; line-height: 20px; text-align: center; font-weight: 400; /* background: green; */ ">
         
        {{ \Session::get('error') }}
    </div>
    @endif