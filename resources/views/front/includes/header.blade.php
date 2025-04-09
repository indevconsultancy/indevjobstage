<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8">

<title>@yield('title','NGO Jobs, International Jobs in Development Sector, Jobs in UN Agency')</title>
<head>

<meta property="og:title" content="Indev Jobs – Jobs in International Development" />
<meta property="og:type" content="website" />
<meta property="og:image" content="https://indevjobs.org/public/assets/images/header/logo2.png" />
<meta property="og:url" content="https://indevjobs.org/" />

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Indev Jobs",
  "url": "https://indevjobs.org/",
  "logo": "https://indevjobs.org/public/assets/images/header/logo2.png",
  "sameAs": [
    "https://www.facebook.com/IndevJobs",
    "https://twitter.com/IndevJobs",
    "https://www.linkedin.com/company/indev-jobs/"
  ],
  "description": "Indev Jobs provides job listings and career opportunities in international development, focusing on NGO jobs, consultancies, and international organizations."
}
</script>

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
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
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
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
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
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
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
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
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
                                    <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
                                 </div>
                              </div>
                              <div class="col-xs-6 col-sm-6">
                                 <div class="cd-dropdown-wrapper">
                                    <a class="house_toggle" href="#0">
                                       <i class="fa fa-bars"></i>
                                    </a>
                                    <nav class="cd-dropdown">
                                       <a href="{{ route('home') }}"><img src="{{ asset('assets/images/header/logo2.png')}}" alt="Logo"></a>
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