<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8">

<title>Post a Job</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<meta name="keywords" content="@yield('meta_keywords','Development Job Portal, Funding, Grant, Internship Jobs in NGOs, International Development Job Vacancies, Jobs in UN Agency, NGO Portal Vacancies, International NGO Recruitment, NGO Recruitment Jobs, NGO Job Hiring.')">
<meta name="description" content="@yield('meta_description','Indevjobs Provides Information on Jobs in NGOs, International Development Sector, and UN Agency. Job Seeker and Consultant can upload their profile in the portal. It also has Article on Career in Development Sector. Information on Funding Opportunity is one of the Unique Service.')">
<link rel="canonical" href="{{url()->current()}}" />
<meta name=author content="Indev Jobs">
<meta name="robots" content="noodp,noydir" />
<meta name="Language" content="English" />
<meta name='rating' content='General'>
<meta name='revisit-after' content='7 days'>
<META name="YahooSeeker" content="INDEX, FOLLOW">
<META name="msnbot" content="INDEX, FOLLOW">
<META name="allow-search" content="yes">
<meta name="MobileOptimized" content="320" />
<!--srart theme style -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/animate.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/font-awesome.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/fonts.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/reset.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/owl.carousel.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/jquery-ui.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/owl.theme.default.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/flaticon.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/sumoselect.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bookmark.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/header.css')}}" />
<link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
   .mainmenu ul li a {
      color: #000000;
      display: block;
      font-size: 13px;
      letter-spacing: 1px;
      text-transform: unset;
      padding: 27px 20px 27px 10px;
      font-family: 'Montserrat', sans-serif;
      -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=80)";
      position: relative;
   }
</style>

<!-- favicon links -->
<link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/header/favicon.ico')}}" />
<script src="{{ asset('assets/js/jquery_min.js')}}"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-558609-5"></script>
<script>
   window.dataLayer = window.dataLayer || [];

   function gtag() {
      dataLayer.push(arguments);
   }
   gtag('js', new Date());
   gtag('config', 'UA-558609-5');
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer> </script>


<!---------------------------------start Pendo------------------------------->
<script>
   (function(apiKey) {
      (function(p, e, n, d, o) {
         var v, w, x, y, z;
         o = p[d] = p[d] || {};
         o._q = o._q || [];
         v = ['initialize', 'identify', 'updateOptions', 'pageLoad', 'track'];
         for (w = 0, x = v.length; w < x; ++w)(function(m) {
            o[m] = o[m] || function() {
               o._q[m === v[0] ? 'unshift' : 'push']([m].concat([].slice.call(arguments, 0)));
            };
         })(v[w]);
         y = e.createElement(n);
         y.async = !0;
         y.src = 'https://cdn.pendo.io/agent/static/' + apiKey + '/pendo.js';
         z = e.getElementsByTagName(n)[0];
         z.parentNode.insertBefore(y, z);
      })(window, document, 'script', 'pendo');

      // This function creates anonymous visitor IDs in Pendo unless you change the visitor id field to use your app's values
      // This function uses the placeholder 'ACCOUNT-UNIQUE-ID' value for account ID unless you change the account id field to use your app's values
      // Call this function after users are authenticated in your app and your visitor and account id values are available
      // Please use Strings, Numbers, or Bools for value types.
      pendo.initialize({
         visitor: {
            id: 'VISITOR-UNIQUE-ID' // Required if user is logged in, default creates anonymous ID
            // email:        // Recommended if using Pendo Feedback, or NPS Email
            // full_name:    // Recommended if using Pendo Feedback
            // role:         // Optional

            // You can add any additional visitor level key-values here,
            // as long as it's not one of the above reserved names.
         },

         account: {
            id: 'ACCOUNT-UNIQUE-ID' // Required if using Pendo Feedback, default uses the value 'ACCOUNT-UNIQUE-ID'
            // name:         // Optional
            // is_paying:    // Recommended if using Pendo Feedback
            // monthly_value:// Recommended if using Pendo Feedback
            // planLevel:    // Optional
            // planPrice:    // Optional
            // creationDate: // Optional

            // You can add any additional account level key-values here,
            // as long as it's not one of the above reserved names.
         }
      });
   })('7a6e6562-c409-40e4-40c4-e07ca27e0fcf');
</script>
<!---------------------------------End Pendo------------------------------->


<!---------------------------Fullstory-------------------------------->
<!-- <script>
window['_fs_host'] = 'fullstory.com';
window['_fs_script'] = 'edge.fullstory.com/s/fs.js';
window['_fs_org'] = 'o-1P7SXS-na1';
window['_fs_namespace'] = 'FS';
(function(m,n,e,t,l,o,g,y){
    if (e in m) {if(m.console && m.console.log) { m.console.log('FullStory namespace conflict. Please set window["_fs_namespace"].');} return;}
    g=m[e]=function(a,b,s){g.q?g.q.push([a,b,s]):g._api(a,b,s);};g.q=[];
    o=n.createElement(t);o.async=1;o.crossOrigin='anonymous';o.src='https://'+_fs_script;
    y=n.getElementsByTagName(t)[0];y.parentNode.insertBefore(o,y);
    g.identify=function(i,v,s){g(l,{uid:i},s);if(v)g(l,v,s)};g.setUserVars=function(v,s){g(l,v,s)};g.event=function(i,v,s){g('event',{n:i,p:v},s)};
    g.anonymize=function(){g.identify(!!0)};
    g.shutdown=function(){g("rec",!1)};g.restart=function(){g("rec",!0)};
    g.log = function(a,b){g("log",[a,b])};
    g.consent=function(a){g("consent",!arguments.length||a)};
    g.identifyAccount=function(i,v){o='account';v=v||{};v.acctId=i;g(o,v)};
    g.clearUserCookie=function(){};
    g.setVars=function(n, p){g('setVars',[n,p]);};
    g._w={};y='XMLHttpRequest';g._w[y]=m[y];y='fetch';g._w[y]=m[y];
    if(m[y])m[y]=function(){return g._w[y].apply(this,arguments)};
    g._v="1.3.0";
})(window,document,window['_fs_namespace'],'script','user');
</script> -->
<!----------------------------End Full story ---------------------->
</head>

<body>
   <div id="fb-root"></div>
   @auth
   @if(Auth::user()->user_type == 'jobseeker')
   <div class="ijobs_top_header_img_wrapper">
      <div class="gc_main_menu_wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 hidden-xs hidden-sm full_width">
                  <div class="gc_header_wrapper">
                     <div class="gc_logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo" class="img-responsive"></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 center_responsive">
                  <div class="ijobs_navi_right_btn_wrapper pull-right">
                     <ul>
                        <li><a href="{{ route('logout') }}"> Logout</a></li>
                     </ul>
                  </div>
                  <div class="header-area hidden-menu-bar stick" id="sticker">
                     <div class="mainmenu ">
                        <ul class="float_left">
                           <li class="has-mega"><a href="{{ url('/') }}" class="gc_main_navigation">Jobs</a></li>
                           <li class="has-mega"><a href="{{ url('/career') }}" class="gc_main_navigation"> Career Corner</a></li>
                           <li class="has-mega"><a href="{{ url('/content/about-us') }}" class="gc_main_navigation"> About Us</a></li>
                           <li class="has-mega"><a href="{{ url('/jobseeker/profile') }}" class="gc_main_navigation"> Profile</a></li>
                        </ul>
                     </div>
                     <header class="mobail_menu">
                        <div class="container-fluid">
                           <div class="row">
                              <div class="col-xs-6 col-sm-6">
                                 <div class="gc_logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                       <a href="#0" class="cd-close">Close</a>
                                       <ul class="cd-dropdown-content">
                                          <li class="has-children">
                                             <a href="#">Post on Indev</a>
                                             <ul class="cd-secondary-dropdown is-hidden">
                                                <li class="go-back"><a href="#0">Go Back</a></li>
                                                <li><a href="{{ url('/products/post-a-job') }}">Post a Job</a></li>
                                                <li><a href="{{ url('/add-funding') }}">Post a Funding Opportunity</a></li>
                                             </ul>
                                          </li>
                                          <li><a href="{{ route('home') }}"> Jobs</a></li>
                                          <li><a href="{{ url('/career') }}"> Career Corner</a></li>
                                          <li><a href="{{ url('/content/about-us') }}"> About Us</a></li>
                                          <li><a href="{{ url('/jobseeker/profile') }}"> My Profile</a></li>
                                       </ul>
                                    </nav>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </header>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   @elseif(Auth::user()->user_type == 'recruiter')
   <div class="ijobs_top_header_img_wrapper">
      <div class="gc_main_menu_wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 hidden-xs hidden-sm full_width">
                  <div class="gc_header_wrapper">
                     <div class="gc_logo">
                        <a href="{{ url('recruiter_jobseeker_list') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo" class="img-responsive"></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 center_responsive">
                  <div class="ijobs_navi_right_btn_wrapper pull-right">
                     <ul>
                        <li><a href="{{ route('logout') }}"> Logout</a></li>
                     </ul>
                  </div>
                  <div class="header-area hidden-menu-bar stick" id="sticker">
                     <div class="mainmenu">
                        <ul class="float_left">
                           <li class="has-mega">
                              <a href="{{ url('/recruiter/one-month-premium-job') }}" class="gc_main_navigation">Post a Job</a>

                           </li>
                           <li class="has-mega"><a href="{{ url('recruiter_jobseeker_list') }}" class="gc_main_navigation"> Jobseeker List</a></li>
                           <li class="has-mega"><a href="{{url('bookmarklist')}}" class="gc_main_navigation">Bookmark List</a></li>
                           <!--  <li class="has-mega"><a href="javascript:void(0)" data-bs-toggle="offcanvas" data-bs-target="#demo" class="gc_main_navigation"> My Profile</a></li> -->
                           <li class="has-mega"><a href="{{ url('recruiter-profile') }}" class="gc_main_navigation"> My Profile</a></li>
                        </ul>
                     </div>
                     <header class="mobail_menu">
                        <div class="container-fluid">
                           <div class="row">
                              <div class="col-xs-6 col-sm-6">
                                 <div class="gc_logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                       <a href="#0" class="cd-close">Close</a>
                                       <ul class="cd-dropdown-content">
                                          <li class="has-children">
                                             <a href="#">Post on Indev</a>
                                             <ul class="cd-secondary-dropdown is-hidden">
                                                <li class="go-back"><a href="#0">Go Back</a></li>
                                                <li><a href="{{ url('/products/post-a-job') }}">Post a Job</a></li>
                                                <li><a href="{{ url('/add-funding') }}">Post a Funding Opportunity</a></li>
                                             </ul>
                                          </li>
                                          <li><a href="{{ route('home') }}"> Jobs</a></li>
                                          <li><a href="{{ url('/career') }}"> Career Corner</a></li>
                                          <li><a href="{{ url('/content/about-us') }}"> About Us</a></li>
                                          <li><a href="{{ url('/jobseeker/profile') }}"> My Profile</a></li>
                                       </ul>
                                    </nav>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </header>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   {{-- offcanvas --}}
   <div class="offcanvas offcanvas_new offcanvas-end " id="demo">
      <div class="offcanvas-header">
         <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body" style="
    padding: 16px;">
         <div class=" d-flex ">
            <div class=" card">
               <div class="border bx-0 bobin">
                  <h4 class="mt-2 mb-2 py-3">Welcome {{Session::get('name');}} </h4>
               </div>
               <div class="">

                  <div class="border bx-0">
                     <h4 class="mt-2 mb-2 py-3"><b>Organization Name :</b> {{Session::get('organization_name');}}</h4>
                  </div>
                  <div class="border bx-0">
                     <h4 class="mt-2 mb-2 py-3"><b>Contact Person :</b> {{Session::get('name');}}</b></h4>
                  </div>
                  <div class="border bx-0">
                     <h4 class="mt-2 mb-2 py-3">&nbsp;<b>Email :</b> {{Session::get('email');}}</h4>
                  </div>
                  <div class="border bx-0">
                     <h4 class="mt-2 mb-2 py-3">&nbsp;<b>Mobile :</b> {{Session::get('phone');}}</h4>
                  </div>

                  <div class="border bx-0">
                     <h4 class="mt-2 mb-2 py-3">&nbsp;<a href="{{url('bookmarklist')}}" style="color:black;">Bookmark : {{Session::get('bookmark');}}</a></h4>
                  </div>
                  <div class="profile mt-2 text-center">
                     <button class="profile_button px-5 mb-2" data-bs-dismiss="offcanvas" data-toggle="modal" data-target="#myModall">Edit Profile</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="modal fade" id="myModall" role="dialog">
      <div class="modal-dialog">
         <form>
            <!-- Modal content-->
            <div class="modal-content">
               <div class="modal-header">
                  {{-- <button type="button" class="close" data-dismiss="modal">&times;</button> --}}
                  <h4 class="modal-title">Update Profile</h4>
               </div>
               <div class="modal-body">
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <input type="hidden" name="jobseekers_id" id="jobseekers_id">
                           <input type="hidden" name="recruiter_id" value="{{Session::get('rec_id');}}">
                           <label>Organization Name *</label>
                           <input type="text" name="org_name" value="{{Session::get('organization_name');}}" id="org_name" class="form-control">
                           <span id="error-message" style="display:none;color:red;">Please enter organization name.</span>
                           <span id="name-error" style="display:none;color:red;">Please enter your organization name.</span>


                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label>Contact Person * </label>
                           <input type="text" class="form-control" value="{{Session::get('name');}}" id="cperson_name" name="c_person" required>
                           <span id="c-error" style="display:none;color:red;">Please enter contact person name.</span>

                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label>Email *</label>
                           <input type="text" class="form-control" value="{{Session::get('email');}}" id="recemail" name="email" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label>Mobile *</label>
                           <input type="text" maxlength="10" class="form-control" value="{{Session::get('phone');}}" id="recmobil" name="mobile">
                           <span id="mobile-error" style="display:none;color:red;">Please enter mobile number.</span>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <button type="button" id="recUpdate" class="btn btn-primary btn-flat">Update</button>
               </div>

            </div>
         </form>
      </div>

   </div>
   @elseif(Auth::user()->user_type == 'admin')
   <div class="ijobs_top_header_img_wrapper">
      <div class="gc_main_menu_wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 hidden-xs hidden-sm full_width">
                  <div class="gc_header_wrapper">
                     <div class="gc_logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo" class="img-responsive"></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 center_responsive">
                  <!--  <div class="ijobs_navi_right_btn_wrapper pull-right">
                              <ul>
                                 <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                              </ul>
                           </div> -->
                  <div class="ijobs_navi_right_btn_wrapper pull-right">
                     <ul>
                        <li><a href="{{ route('logout') }}"> Logout</a></li>
                     </ul>
                  </div>
                  <div class="header-area hidden-menu-bar stick" id="sticker">
                     <!-- mainmenu start -->
                     <div class="mainmenu">
                        <ul class="float_left">
                           <li class="has-mega">
                              <a href="{{ url('/products/post-a-job') }}" class="gc_main_navigation">Post a job</a>
                              <!--  <ul class="menu">
                                          <li class="first leaf"><a
                                             href="{{ url('/products/post-a-job') }}"
                                             title="">Post a job</a></li>
                                          <li class="last leaf" style="text-align: left;"><a
                                             href="{{ url('/add-funding') }}"
                                             title="">Post a funding opportunity</a></li>
                                       </ul> -->
                           </li>
                           <li class="has-mega"><a href="{{ route('home') }}" class="gc_main_navigation"> Jobs</a></li>
                           <li class="has-mega"><a href="{{url('/funding')}}" class="gc_main_navigation"> Funding</a></li>
                           <li class="has-mega"><a href="{{ url('/career') }}" target="_blank" class="gc_main_navigation"> Career Corner</a></li>
                           <li class="has-mega"><a href="{{ url('/content/about-us') }}" class="gc_main_navigation"> About Us</a></li>
                        </ul>
                     </div>
                     <header class="mobail_menu">
                        <div class="container-fluid">
                           <div class="row">
                              <div class="col-xs-6 col-sm-6">
                                 <div class="gc_logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                       <a href="#0" class="cd-close">Close</a>
                                       <ul class="cd-dropdown-content">
                                          <li class="has-children">
                                             <a href="#">Post on Indev</a>
                                             <ul class="cd-secondary-dropdown is-hidden">
                                                <li class="go-back"><a href="#0">Go Back</a></li>
                                                <li><a href="{{ url('/products/post-a-job') }}">Post a Job</a></li>
                                                <li><a href="{{ url('/add-funding') }}">Post a Funding Opportunity</a></li>
                                             </ul>
                                          </li>
                                          <li><a href="{{ route('home') }}"> Jobs</a></li>
                                          <li><a href="{{url('/funding')}}"> Funding</a></li>
                                          <li><a href="{{ url('/career') }}"> Career Corner</a></li>
                                          <li><a href="{{ url('/content/about-us') }}"> About Us</a></li>
                                          <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                                    </nav>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </header>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   @elseif(Auth::user()->user_type == 'subscriber')
   <div class="ijobs_top_header_img_wrapper">
      <div class="gc_main_menu_wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 hidden-xs hidden-sm full_width">
                  <div class="gc_header_wrapper">
                     <div class="gc_logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo" class="img-responsive"></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 center_responsive">
                  <!-- <div class="ijobs_navi_right_btn_wrapper pull-right">
                              <ul>
                                 <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                              </ul>
                           </div> -->
                  <div class="ijobs_navi_right_btn_wrapper pull-right">
                     <ul>
                        <li><a href="{{ route('logout') }}"> Logout</a></li>
                     </ul>
                  </div>
                  <div class="header-area hidden-menu-bar stick" id="sticker">
                     <!-- mainmenu start -->
                     <div class="mainmenu ">
                        <ul class="float_left">
                           <li class="has-mega">
                              <a href="{{ url('/products/post-a-job') }}" class="gc_main_navigation">Post a job</a>

                           </li>
                           <li class="has-mega"><a href="{{ route('home') }}" class="gc_main_navigation"> Jobs</a></li>
                           <li class="has-mega"><a href="{{url('/funding')}}" class="gc_main_navigation"> Funding</a></li>
                           <li class="has-mega"><a href="{{ url('/career') }}" target="_blank" class="gc_main_navigation"> Career Corner</a></li>
                           <li class="has-mega"><a href="{{ url('/content/about-us') }}" class="gc_main_navigation"> About Us</a></li>
                           <!-- <li class="has-mega">
                                       <a href="#" class="gc_main_navigation">Login/ Register</a>
                                     <ul class="menu">
                                          <li class="first leaf"><a
                                             href="{{route('login')}}"
                                             title="">Jobseeker</a></li>
                                          <li class="last leaf" style="text-align: left;"><a
                                             href="{{url('recruiter')}}"
                                             title="">Recruiter</a></li>
                                       </ul> 
                                    </li>
                                 </ul> -->
                     </div>
                     <header class="mobail_menu">
                        <div class="container-fluid">
                           <div class="row">
                              <div class="col-xs-6 col-sm-6">
                                 <div class="gc_logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                       <a href="#0" class="cd-close">Close</a>
                                       <ul class="cd-dropdown-content">
                                          <li class="has-children">
                                             <a href="#">Post on Indev</a>
                                             <ul class="cd-secondary-dropdown is-hidden">
                                                <li class="go-back"><a href="#0">Go Back</a></li>
                                                <li><a href="{{ url('/products/post-a-job') }}">Post a Job</a></li>
                                                <li><a href="{{ url('/add-funding') }}">Post a Funding Opportunity</a></li>
                                             </ul>
                                          </li>
                                          <li><a href="{{ route('home') }}"> Jobs</a></li>
                                          <li><a href="{{url('/funding')}}"> Funding</a></li>
                                          <li><a href="{{ url('/career') }}"> Career Corner</a></li>
                                          <li><a href="{{ url('/content/about-us') }}"> About Us</a></li>
                                          <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                                    </nav>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </header>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   @endif
   @else
   <div class="ijobs_top_header_img_wrapper">
      <div class="gc_main_menu_wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 hidden-xs hidden-sm full_width">
                  <div class="gc_header_wrapper">
                     <div class="gc_logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo" class="img-responsive"></a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 center_responsive">
                  <!-- <div class="ijobs_navi_right_btn_wrapper pull-right">
                              <ul>
                                 <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                              </ul>
                           </div> -->
                  <div class="header-area hidden-menu-bar stick" id="sticker">
                     <!-- mainmenu start -->
                     <div class="mainmenu">
                        <ul class="float_left">
                           <li class="has-mega">
                              <a href="{{ url('/products/post-a-job') }}" class="gc_main_navigation">Post a Job</a>

                           </li>
                           <li class="has-mega"><a href="{{ route('home') }}" class="gc_main_navigation"> Jobs</a></li>
                           <li class="has-mega"><a href="{{url('/funding')}}" class="gc_main_navigation"> Funding</a></li>
                           <li class="has-mega"><a href="{{ url('/career') }}" target="_blank" class="gc_main_navigation"> Career Corner</a></li>
                           <li class="has-mega"><a href="{{ url('/content/about-us') }}" class="gc_main_navigation"> About Us</a></li>
                           <li class="has-mega">
                              <a href="#" class="gc_main_navigation">Login/ Register</a>
                              <ul class="menu">
                                 <li class="first leaf"><a href="{{url('jobseeker/login')}}" title="">Jobseeker</a></li>
                                 <li class="last leaf" style="text-align: left;"><a href="{{url('recruiter')}}" title="">Recruiter</a></li>
                                 <li class="last leaf" style="text-align: left;"><a href="{{url('subscriber-login')}}" title="">Subscriber</a></li>
                              </ul>
                           </li>
                        </ul>
                     </div>
                     <header class="mobail_menu">
                        <div class="container-fluid">
                           <div class="row">
                              <div class="col-xs-6 col-sm-6">
                                 <div class="gc_logo">
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}"></a>
                                       <a href="#0" class="cd-close">Close</a>
                                       <ul class="cd-dropdown-content">
                                          <li class="has-children">
                                             <a href="#">Post on Indev</a>
                                             <ul class="cd-secondary-dropdown is-hidden">
                                                <li class="go-back"><a href="#0">Go Back</a></li>
                                                <li><a href="{{ url('/products/post-a-job') }}">Post a Job</a></li>
                                                <li><a href="{{ url('/add-funding') }}">Post a Funding Opportunity</a></li>
                                             </ul>
                                          </li>
                                          <li><a href="{{ route('home') }}"> Jobs</a></li>
                                          <li><a href="{{url('/funding')}}"> Funding</a></li>
                                          <li><a href="{{ url('/career') }}"> Career Corner</a></li>
                                          <li><a href="{{ url('/content/about-us') }}"> About Us</a></li>
                                          <li><a href="{{ route('signin') }}"> Login/ Register</a></li>
                                    </nav>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </header>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   @endauth
   <!-- Header Wrapper End -->
<style>
    .ijobs_tittle_breadcrumb_wrapper li {
        margin-left: 20px;
        float: left;
        text-transform: none;
    }

    .orjob {
        color: #ff0000;
        -webkit-text-stroke-width: medium;
        margin-bottom: 34px;
    }
    .free-btn{
        width: 85px !important;
        margin-right: -84% !important;

    }
    .postjobs{
     width: 270px !important;
     margin-right: 1% !important;
    margin-top: 14%;
    top: auto;
    }
    /* .ijobs_bottom_footer_Wrapper {
    float: left;
    width: 100%;
    border-top: 1px dashed #cbcbcb;
    margin-top: 180px;
    padding-top: 12px;
    padding-bottom: 12px;
} */



.free-wrapper, .premium-wrapper {
    min-height: 100%;
}
</style>
<div class="breadcrumb-bg">
    <div class="container">
        <div class="breadcrumb-div mb-0">
            <div>
                <h4>Post a Job</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Post a Job</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_listing_left_sidebar_wrapper">
                            <div class="row">
                                <div class="col-md-5 col-lg-5 col-sm-12 col-xs-12">
                                    <div class="free-wrapper">
                                    <div class="card-header"><h3 style="font-size: 25px; ">Post a job</h3>
                                        </div>
                                        <!-- <div class="icon">
                                                <i class="fa fa-briefcase" aria-hidden="true"></i>
                                                </div>
                                                 <h3 class="packeg-name">Post Free Job</h3> -->
                                        <div class="features">
                                            <ul>
                                                <!-- <li>Post Job Unlimited </li> -->
                                                <!-- <li>View Candidate Profile </li> -->
                                                <!-- <li>Get Post Alert</li> -->

                                                <!-- <li>View Candidates Unlimited</li> -->
                                                <!-- <li>30 Days Expired</li> -->
                                            </ul>
                                            <a href="{{ url('/add-free-job') }}"><button class="free-btn postjobs">Post</button></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 col-lg-2" style="margin-top:8%; ">
                                    <h2 class="orjob text-center"> - or - </h2>
                                </div>
                                <div class="col-md-5 col-lg-5 col-sm-12 col-xs-12">
                                    <div class="premium-wrapper">
                                        <div class="card-header"><h3  style="font-size: 25px; margin-left: -40%;">Post a premium job</h3>
                                        </div>
                                        <!-- <div class="icon">
                                              <i class="fa fa-briefcase" aria-hidden="true"></i>
                                              </div>
                                              <h3 class="packeg-name">Post Premium Job</h3> -->
                                                                                              
                                        <div class="features">
                                            <b style="margin-left:-40%"> Why to go for premium job posting ?</b>
                                            <ul>
                                               
                                                <li>Your job will be his highlighted on the home page</li>
                                                <li>Will be posted in Linked in reaching to 150,000 development professional </li>

                                            </ul>
                                            <a href="{{ url('/add-premium-job') }}"><button class="free-btn" style="margin-top: 4px;">Post</button></a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <?php /*?><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_downlord_main_wrapper">
                            <div class="ijobs_downlord_img_overlay"></div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="ss_download_wrapper_details">
                                            <h1><span>For free </span><br>Jobs Posting</h1>
                                            <a href="#" class="click-btn"><i class="fa fa-angle-right"
                                                    aria-hidden="true"></i> Click Here</a>
                                            <p>For premium jobs posting, Please send the job detail to <a
                                                    href="#">editor@indevjobs.org</a> </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="cc_featured_product_main_wrapper">
                                    <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-25">
                                        <h2>Costing</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="pricing_box_wrapper">
                                    <div class="box_heading_wrapper">
                                        <h4>For 1 Month</h4>
                                    </div>
                                    <div class="price_box_wrapper">
                                        <div class="price_box">
                                            <h1><span>USD</span>80</h1>
                                        </div>
                                        <p>(Or equivalent in national currency)</p>
                                    </div>
                                    <div class="pricing_cont_wrapper">
                                        <div class="pricing_cont">
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i> 1 Job Posting</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="pricing_btn_wrapper">
                                        <div class="pricing_btn">
                                            <ul>
                                                <li><a href="#"><i class="fa fa-plus-circle"></i> Get Started</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="ijobs_pricing_label_wrapper">
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="pricing_box_wrapper">
                                    <div class="box_heading_wrapper">
                                        <h4>For 1 Year</h4>
                                    </div>
                                    <div class="price_box_wrapper">
                                        <div class="price_box">
                                            <h1><span>USD</span>500</h1>
                                        </div>
                                        <p>(Or equivalent in national currency)</p>
                                    </div>
                                    <div class="pricing_cont_wrapper">
                                        <div class="pricing_cont">
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i> Unlimied Job Posting</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="pricing_btn_wrapper">
                                        <div class="pricing_btn">
                                            <ul>
                                                <li><a href="#"><i class="fa fa-plus-circle"></i> Get Started</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="ijobs_pricing_label_wrapper">
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="ijobs_listing_left_sidebar_wrapper">

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="cc_featured_product_main_wrapper pb-0">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                            <h2>Pay with PayPal </h2>
                                        </div>
                                        <div class="clearfix"></div>
                                        <p class="mt-20">One Month Premium Job Posting:</p>
                                    </div>
                                    <h2 class="mt-15 mb-15 text-theme-colored">$80.00</h2>
                                    <a class="pricing_cart" href="#"><i class="fa fa-cart-plus"></i> Add to Cart</a>
                                </div>

                                <div class="col-md-4">
                                    <div class="paypal-box"><img
                                            src="https://indevjobs.org/public/assets/images/PayPal-Logo-1.png"
                                            class="img-responsive"></div>
                                </div>
                            </div>


                        </div>

                        <div class="ijobs_listing_left_sidebar_wrapper">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cc_featured_product_main_wrapper">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                            <h2>Offline Payments </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <table class="table-bordered payment-table">
                                <thead>
                                    <tr>
                                        <th colspan="2">Payment Instruction:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>Name of the Company :</th>
                                        <td>
                                            <p><strong>Indev Consultancy Pvt. Ltd.</strong></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Account Number :</th>
                                        <td>
                                            <p>05882020000171</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>IFSC Code :</th>
                                        <td>
                                            <p>HDFC0000588</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Bank Address :</th>
                                        <td>
                                            <p><strong>HDFC Bank Ltd.</strong><br>PlatNo.8, Sector-4, RKPuram, Opp
                                                Capital Court Building, New Delhi- 110022</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Instruction for International Transfer :</th>
                                        <td>
                                            <p>U.S. Dollars : Payments should be made To JPMorgan Chase Bank, New York
                                            </p>
                                            <p>(payment should be routed either via CHIPS ABA 0002 OR FED ABA 021000021)
                                            </p>
                                            <p> for further credit to : HDFC Swift Address:-HDFCINBB</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="cc_featured_product_main_wrapper  mb-30">
                                <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-30">
                                    <h2>Why to go for premium job posting</h2>
                                </div>
                            </div>

                            <ul class="mb-30 mt-50">
                                <li> Your job will reach to around 50,000 development professional registered in our
                                    linkedin group</li>
                                <li> It will get a premium place in indevjobs.org home page</li>
                                <li> Preminum job will reach to all newsletter subscriber </li>
                                <li> Proactive promotion are done in all of our social media channels</li>
                                <li> Customised alert are sent to the subscribers based on skill set matching</li>
                            </ul>
                        </div>
                    </div><?php */ ?>

                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                    <div class="ijobs_first_right_sidebar_main_wrapper">
                        <div class="row">
                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="https://indevjobs.org/public/assets/images/header/logo.png"
                                        alt="logo">
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="mailto:editor@indevjobs.org"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->

                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <a href="{{url('/jobseeker/register')}}" class="mt-30 btn btn-side">Job Seekers Sign Up</a>
                        </div> -->
                            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_rightside_career_wrapper mt-30">
                                <div class="ijobs_rightside_career_heading">
                                    <h4>On Facebook</h4>
                                </div>
                                <div class="ijobs_rightside_career_main_content ">
                                    <div class="fb-page" data-href="https://www.facebook.com/indevjobs.org/"
                                        data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                                        data-adapt-container-width="true" data-hide-cover="true"
                                        data-show-facepile="false"></div>
                                </div>

                            </div>
							<a href="https://validator.w3.org/check?uri=https://www.indevconsultancy.com/business-development-executive-at-indev.php"  target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" /></a>
                        </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<div class="ijobs_main_footer_img_wrapper my-footer">
    <div class="ijobs_footer_main_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="ijobs_bottom_footer_Wrapper">
                        <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                                <div class="ijobs_bottom_footer_left_cont">
                                    <p>&copy; 2021 IndevJobs. All Rights Reserved. <!--| Technology Partner: <a href="http://indevconsultancy.com/" target="_blank">  Indev Consultancy Pvt. Ltd</a></p>-->
                                </div>
                                <div class="ijobs_bottom_top_scrollbar_wrapper ">
                                    <a href="javascript:" id="back-to-top"><i class="fa fa-angle-up"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="ft-right-div">
                                    <div>
                                        <a href="#" target="_blank">Disclaimer</a> | <a href="#" target="_blank">Privacy Policy</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- jp footer Wrapper End -->

<!--main js file start-->
<script src="{{ asset('assets/js/jquery-ui-1.12.1.js')}}"></script>
<script src="{{ asset('assets/js/bootstrap.js')}}"></script>
<script src="{{ asset('assets/js/jquery.menu-aim.js')}}"></script>
<script src="{{ asset('assets/js/jquery.countTo.js')}}"></script>
<script src="{{ asset('assets/js/jquery.inview.min.js')}}"></script>
<script src="{{ asset('assets/js/owl.carousel.js')}}"></script>
<script src="{{ asset('assets/js/modernizr.js')}}"></script>
<script src="{{ asset('assets/js/select2.full.min.js')}}"></script>
<script src="{{ asset('assets/js/slick.js')}}"></script>
<script src="{{ asset('assets/js/jquery.sumoselect.min.js')}}"></script>
<script src="{{ asset('assets/js/jquery.validate.min.js')}}"></script>
<script src="{{ asset('assets/js/custom.js')}}"></script>
<script src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>



<script>
    jQuery(document).ready(function() {
        jQuery('.partner-slider1').slick({
            draggable: false,
            slidesToShow: 4,
            infinite: true,
            slidesToScrol1: 1,
            autoplay: true,
            autoplaySpeed: 0,
            arrows: false,
            // prevArrow: "<button type='button' class='slick-prev pull-left'><i class='fa fa-angle-left' aria-hidden='true'></i></button>",
            // nextArrow: "<button type='button' class='slick-next pull-right'><i class='fa fa-angle-right' aria-hidden='true'></i></button>",
            speed: 3000,
            easing: 'linear',
            variableWidth: true,
            pauseOnHover: true,
            // slide: '.partner-slider1 .group',
            swipeToSlide: true,
        });
        jQuery('.partner-slider1').hover(function() {
            //jQuery('.slider').slick("slickSetOption", "slidesToScroll", 0, false);

        }, function() {
            //jQuery('.slider').slick("slickSetOption", "slidesToScroll", 1, false);                
        });
        jQuery('.partner-slider1 .item').hover(function() {
            var $neededSpace = (170 + 95);
            jQuery(this).removeClass('display-left');


            var $myPosX = ((jQuery('.partner-slider1').offset().left) + (jQuery('.partner-slider1').outerWidth(true))) - jQuery(this).offset().left;

            if ($myPosX < $neededSpace) {
                jQuery(this).addClass('display-left');

            }
        });
        jQuery('.prev').click(function() {
            alert("!");
            jQuery('.partner-slider1').slick('slickPrev');

        });
        jQuery('.next').hover(function() {
            jQuery('.partner-slider1').slick('slidesToScroll', 1, true, false);


        });

        // Custom carousel nav
        // jQuery('.our-partner-left').click(function() {
        //  jQuery('.partner-slider1').slick('slickPrev');

        // });

        // jQuery('.our-partner-right').click(function(e) {
        //  e.preventDefault();
        //  jQuery('.partner-slider1').slick('slickNext');

        // });


    });
</script>
<script>
    var allslides = document.querySelector(".partner-slider1");
    for (var i = allslides.children.length; i >= 0; i--) {
        allslides.appendChild(allslides.children[Math.random() * i | 0]);
    };
</script>

<script>
    $('.mt-select, .login-mt-select').SumoSelect({
        selectAll: true,
    });
    $(document).ready(function() {
        var yearend = new Date().getFullYear();
        var yearstart = yearend - 18;
        var newstart = yearstart - 80;
        $('.datepicker').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy',
            yearRange: newstart + ":" + yearstart,
            maxDate: '-18y',
            autoclose: true,
        });
    });
    $(document).ready(function() {
        var yearend = new Date().getFullYear();
        var yearstart = yearend;
        var newstart = yearstart - 40;
        $('.datepicker_new').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy',
            yearRange: newstart + ":" + yearstart,
            maxDate: '0y',
            autoclose: true,
        });
    });
</script>
<script>
    $(document).ready(function() {
        var yearend = new Date().getFullYear();
        var yearstart = yearend;
        var newstart = yearstart;
        $('.datepicker_d').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy',
            yearRange: newstart + ":" + yearstart,
            //maxDate: '-18y',
            autoclose: true,
        });
    });
</script>
<script>
    $("#edit-summary").click(function() {
        $('#summary').show();
        $(this).hide();
    });
    $("#hide-summary").click(function() {
        $('#summary').hide();
        $('#edit-summary').show();
    });
</script>

<script>
    $('.multiple-select-select5').select2({
        placeholder: "Multiple country Selection",
        maximumSelectionLength: 6,
        closeOnSelect: false
    });
    $('.multiple-select-select4').select2({
        placeholder: "Multiple country Selection",
        maximumSelectionLength: 6,
        closeOnSelect: false
    });
    $('.multiple-select-select3').select2({
        placeholder: "Multiple State Selection",
        maximumSelectionLength: 6,
        closeOnSelect: false
    });
    $('.multiple-select-select2').select2({
        placeholder: "Multiple Skill Selection",
        maximumSelectionLength: 6,
        closeOnSelect: false
    });

    $("#msform").validate({
        rules: {
            name: "required",
            country: "required",
            country_id: "required",
            email: {
                required: true,
                email: true
            },
            phone: {
                required: true,
                number: true,
                maxlength: 10,
                minlength: 10
            },
            job_type: "required",
            fundind_type: "required",
        },
        messages: {
            name: "Please specify your namee",
            email: "Please enter a valid email id",
            country_id: "Please select your country",
            phone: "Please enter a valid phone number",

        }
    })
    // jobseeker validation
    $.validator.addMethod('filesize', function(value, element, arg) {
        if (element.files[0].size <= arg) {
            return true;
        } else {
            return false;
        }
    });
    $("#jsform2").validate({
        rules: {
            dob: "required",
            gender: "required",
            skill_sets: "required",
            experience_id: "required",
            qualification_id: "required",
            pic: {
                required: false,
                // extension: "jpg | jpeg | png",
                // filesize : 100,
                //accept:"image/jpeg,image/png",
                //filesize: 100   //max size 100 kb
            },
            cv: {
                required: true,
            },
        },
        messages: {
            dob: "Please specify your date of birth",
            gender: "Please specify your gender",
            skill_sets: "Please select atleast one skill",
            phone: "Please enter a valid phone number",
            experience_id: "Please specify your experience",
            qualification_id: "Please specify your qualification",
            // pic: {
            // required: 'This field is required',
            // extension: "Please Select a valid extention",
            // filesize: 'max size must be equal to or less than 100 kb'
            // },
        }
    })

    $.validator.addMethod("specialChars", function(value, element) {
        var regex = new RegExp("^[a-zA-Z ]+$");
        var key = value;

        if (!regex.test(key)) {
            return false;
        }
        return true;
    }, "please use only alphanumeric or alphabetic characters");
    $("#regform").validate({
        rules: {
            full_name: {
                required: true,
                specialChars: true
            },
            country: "required",
            country_id: "required",
            state_id: "required",
            captcha: "required",
            qualification_id: "required",
            gender: "required",
            experance_id: "required",
            mobile_number: {
                required: true,
                number: true,
                maxlength: 10,
                minlength: 10
            },
            email: {
                required: true,
                email: true
            },
        },
        messages: {
            full_name: "Please specify your name.",
            email: "Please enter a valid email ID.",
            country_id: "Please select your country.",
            state_id: "Please select your State/Province/City.",
            mobile_number: "Please enter a valid mobile number.",
            experience_id: "Please specify your experience",
            qualification_id: "Please specify your qualification",
            gender: "Please specify your gender",
            captcha: "Please enter captcha.",
        }

    })
    $.validator.addMethod("pwcheck", function(value) {
        return /^[A-Za-z0-9\d=!\-@._*#$]*$/.test(value) // consists of only these
            &&
            /[a-z]/.test(value) // has a lowercase letter
            &&
            /\d/.test(value) // has a digit
    });
    $("#cngform").validate({
        rules: {
            new_password: {
                required: true,
                pwcheck: true,
                minlength: 8
            },
            confirm_password: {
                required: true,
                equalTo: "#new_password"
            },
        },
        messages: {
            new_password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 8 characters long",
                pwcheck: "Password must contain special character, number, text, and minimum length should be 8"
            },
            confirm_password: {
                required: "Please provide a password",
                equalTo: "Please enter the same password as above"
            },

        }

    })
    /////
    $.validator.addMethod("pwcheck", function(value) {
        return /^[A-Za-z0-9\d=!\-@._*#$]*$/.test(value) // consists of only these
            &&
            /[a-z]/.test(value) // has a lowercase letter
            &&
            /\d/.test(value) // has a digit
    });
    $("#lgform").validate({
        rules: {
            email: {
                required: true,
                email: true,

            },
            captcha: "required",
        },
        messages: {
            email: "Please enter a valid email id.",
            password: "Please enter a valid password.",
            captcha: "Please enter captcha."
        }

    })
    //////
    $("#rstform").validate({
        rules: {
            password: {
                required: true,
                pwcheck: true,
                minlength: 8
            },
            password_confirmation: {
                required: true,
                equalTo: "#password"
            },
        },
        messages: {
            password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 8 characters long",
                pwcheck: "Password must contain special character, number, text, and minimum length should be 8"
            },
            password_confirmation: {
                required: "Please provide a password",
                equalTo: "Please enter the same password as above"
            },

        }

    })
    $('#send-can-email').attr("disabled", "disabled");
    $('#jobseeker-select input[type=checkbox]').change(function() {
        //alert('running');
        slected_can = Array();
        $("#jobseeker-select input[type=checkbox]:checked").each(function() {
            slected_can.push($(this).val());
        });
        var total_count = $('#jobseeker-select').find('input[name="jobseeker_candidate[]"]:checked').length;
        if (total_count > 0) {
            $('#send-can-email').removeAttr("disabled");
        } else {
            $('#send-can-email').attr("disabled", "disabled");
        }
        $('#selected-profile').html(total_count);
        $('#jobseeker-select input[name="profiles"]').val(slected_can);

        // console.log(slected_can);
        // console.log(total_count);
    });
</script>

<script>
    $('.dropify').dropify();
</script>
<script>
    $('.dropify-dp').dropify({
        messages: {
            'default': 'Drag and drop a file here or click',
            'replace': 'Drag and drop or click to replace',
            'remove': 'Remove',
            'error': 'the file size is too big please select less than 100kb'
        }
    });
    $('.dropify-cv').dropify({
        messages: {
            'default': 'Drag and drop a file here or click',
            'replace': 'Drag and drop or click to replace',
            'remove': 'Remove',
            'error': 'the file size is too big please select less than 300kb'
        }
    });
</script>
<script>
    dob = new Date($('#agetext').attr('value'));
    var today = new Date();
    var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
    //alert(dob);
    $('#agetext').text(age);
    $(document).ready(function() {
        (function(a) {
            a.fn.gdocsViewer = function(b) {
                var c = {
                    width: "100%",
                    height: "1200"
                };
                if (b) {
                    a.extend(c, b)
                }
                return this.each(function() {
                    var d = a(this).attr("href");
                    var e = d.substring(d.lastIndexOf(".") + 1);
                    if (/^(tiff|pdf|ppt|pps|doc|docx)$/.test(e)) {
                        a(this).after(function() {
                            var g = a(this).attr("id");
                            var f = (typeof g !== "undefined" && g !== false) ? g + "-gdocsviewer" : "";
                            return '<div id="' + f + '" class="gdocsviewer"><iframe id="iframe-doc" src="https://docs.google.com/viewer?embedded=true&url=' + encodeURIComponent(d) + '" width="' + c.width + '" height="' + c.height + '" style="border: none;"></iframe></div>'
                        })
                    }
                })
            }
        })(jQuery);
        //$('a.embed').gdocsViewer();
        $('a.embed').gdocsViewer();


        var head = $("#iframe-doc").contents().find("head");
        var css = '<style type="text/css">' +
            '.ndfHFb-c4YZDc-Wrql6b{background:white}; ' +
            '</style>';
        $(head).append(css);
    });
    $('.agecal').each(function() {
        dob = new Date($(this).attr('value'));
        var today = new Date();
        var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
        //alert(dob);
        $(this).text(age);
    });

    $('body').on('focus', ".datepicker_new", function() {
        $(this).datepicker();
    });
    $('body').on('focus', ".datepicker_d", function() {
        $(this).datepicker();
    });
    $('body').on('focus', ".datepicker", function() {
        $(this).datepicker();
    });


    $.validator.addMethod("specialChars", function(value, element) {
        var regex = new RegExp("^[a-zA-Z ]+$");
        var key = value;

        if (!regex.test(key)) {
            return false;
        }
        return true;
    }, "please use only alphanumeric or alphabetic characters");
    $("#recuform").validate({
        rules: {
            full_name: {
                required: true,
                specialChars: true
            },
            country: "required",
            country_id: "required",
            captcha: "required",
            organization: "required",
            mobile_number: {
                required: true,
                number: true,
                maxlength: 10,
                minlength: 10
            },
            email: {
                required: true,
                email: true
            },
        },
        messages: {
            full_name: "Please specify your name.",
            email: "Please enter a valid email ID.",
            country_id: "Please select your country.",
            organization: "Please enter your organization.",
            mobile_number: "Please enter a valid mobile number.",
            captcha: "Please enter captcha.",
        }

    })
</script>
<script>
    $('#recUpdate').on('click', function() {
        //  alert("hii");
        var rec_name = $('#cperson_name').val();
        var org_name = $('#org_name').val();
        var recmobil = $('#recmobil').val();
        var recemail = $('#recemail').val();
        $.ajax({
            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ url('/editrec') }}",
            type: "post",
            data: {
                cperson_name: $('#cperson_name').val(),
                org_name: $('#org_name').val(),
                recmobil: $('#recmobil').val(),
                recemail: $('#recemail').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(Result) {
                // alert(Result.status);
                if (Result.status) {
                    localStorage.setItem("Status", Result.status)
                    window.location.reload();
                }

            }
        })
    });
</script>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
<script>
    $(document).ready(function() {
        //get it if Status key found
        // console.log(localStorage.getItem("Status"));
        if (localStorage.getItem("Status")) {
            toastr.success('Data updated successfully', ' Alert', {
                timeOut: 5000
            });
            localStorage.clear();
        }
    });
</script>
<script>
    $("#recmobil").on("keypress keyup blur", function(event) {
        $(this).val($(this).val().replace(/[^\d].+/, ""));
        if ((event.which < 48 || event.which > 57)) {
            event.preventDefault();
        }
    });
</script>
<script>
    //   const inputField = document.getElementById('org_name','c_person');
    //   const errorMessage = document.getElementById('error-message');

    const nameInput = document.getElementById('org_name');
    const cInput = document.getElementById('cperson_name');
    const mobileInput = document.getElementById('recmobil');

    const nameError = document.getElementById('name-error');
    const emailError = document.getElementById('c-error');
    const passwordError = document.getElementById('mobile-error');

    function validateName() {
        if (nameInput.value.trim() === '') {
            nameError.style.display = 'block';
        } else {
            nameError.style.display = 'none';
        }
    }

    function validateCp() {
        if (cInput.value.trim() === '') {
            emailError.style.display = 'block';
        } else {
            emailError.style.display = 'none';
        }
    }

    function validatemobile() {
        if (mobileInput.value.trim() === '') {
            passwordError.style.display = 'block';
        } else {
            passwordError.style.display = 'none';
        }
    }
    nameInput.addEventListener('input', validateName);
    cInput.addEventListener('input', validateCp);
    mobileInput.addEventListener('input', validatemobile);
</script>
<script>
    function FilterValidate(rr) {
        const myButton = document.getElementById('filter-submit');
        if (rr != '') {
            // Remove the disabled attribute
            myButton.removeAttribute('disabled');
        } else {
            // Add the disabled attribute
            myButton.setAttribute('disabled', true);
        }
    }
</script>

<!-- faq script
<script>
        $(".faq-plus").on('click',function(){
            $(this).parent().parent().find('.faq-body').slideToggle();
        })
    </script> -->
</body>

</html>