@extends('front.layouts.master')
@section('content')
<style>
    .invalid-feedback {
        color: red;
    }

    .fade {
        opacity: 1;
    }
</style>
<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>International Funding Agency </h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="index.php">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>International Funding Agency</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="ijobs_filter-box mt-0">
                    <div class="row">

                        <div class="col-md-12">
                            <form method="get">
                                <div class="form-group filter-inputs">
                                    <div>
                                        <select class="form-control" name="course_name" id="course_name">
                                            <option value="">Sector</option>
                                            <option value="1">Health , Education</option>

                                        </select>
                                    </div>

                                    <div>
                                    <input type="text" class="form-control" name="" placeholder="text">
                                            
                                    </div>

                                    <div>
                                        <input type="submit" value="Search" class="btn btn-primary">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-9">
                <div class="ijobs_listing_left_sidebar_wrapper">
                    <div class="cc_featured_product_main_wrapper">

                        <div class="ijobs_listing_left_sidebar_wrapper">
                            <div>
                                <table class="table-bordered payment-table mb-15" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Name of the Funding Agency</th>
                                            <th>Sector</th>
                                            <th>Target Countries</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>UK Commonwealth Scholarship</td>
                                            <td>Health , Education</td>
                                            <td>UK,New Zealand,Singapore</td>
                                            <td><a class="btn btn-secondary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>DAAD Scholarships</td>
                                            <td>Health , Education</td>
                                            <td>Germany</td>
                                            <td><a class="btn btn-secondary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>UK Chevening Scholarship</td>
                                            <td>Health , Education</td>
                                            <td>UK</td>
                                            <td><a class="btn btn-secondary">View</a></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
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
                        <div class="col-md-12">
                            <div class="side-carousel">

                                <div>
                                    <a href="https://stage.indevjobs.org/jobs/policy-and-advocacy-specialist">
                                        <div class="job-list premium">
                                            <div class="job-img">
                                                <div>
                                                    <img src="https://stage.indevjobs.org/public/storage/organization/img-1652083889-6278ccb138d83.png" />
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Policy and Advocacy Specialist</h4>
                                                <p>World Food Programme, New Delhi, India</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://stage.indevjobs.org/jobs/field-research-supervisor">
                                        <div class="job-list premium">
                                            <div class="job-img">
                                                <div>
                                                    <img src="https://stage.indevjobs.org/public/storage/organization/img-1652264519-627b8e47683bc.png" />
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Field Research Supervisor</h4>
                                                <p>United Nations Office for Project Services, Delhi, India</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div>
                                    <a href="https://stage.indevjobs.org/jobs/senior-administrative-assistant-3">
                                        <div class="job-list premium">
                                            <div class="job-img">
                                                <div>
                                                    <img src="https://stage.indevjobs.org/public/storage/organization/img-1652082745-6278c83944748.jpeg" />
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>Senior Administrative Assistant</h4>
                                                <p>United Nations Development Programme, New Delhi, India</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <!-- <div class="side-bar" style="height: 20rem;">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
            <div class="ijobs_add_resume_wrapper">
              <div class="ijobs_add_resume_img_overlay"></div>
              <div class="ijobs_add_resume_cont">

                <h4>Get instant alert on jobs and funding opportunities</h4>
                <ul>
                  <li><a href="https://stage.indevjobs.org/create-alert"> Register Here</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div> -->

                <!-- <div class="side-bar">
          <div class="top-bar">
            <h3>Latest Articles</h3>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="article-sld">


                <div>
                  <a href="https://stage.indevjobs.org/career/career-counsel/things-to-do to-change-up-your-career">
                    <div class="job-list article">
                      <div class="job-img">
                        <div>
                          <img src="https://stage.indevjobs.org/public/storage/story/thumbnail/img-1652950367-6286055f0f4b1.png" />
                        </div>
                      </div>
                      <div class="job-data">
                        <h4>Things to do to Change up Your Career </h4>
                        <p class="tags">
                          <span><i class="fa fa-user"></i></span> James Daniels
                          <span><i class="fa fa-calendar"></i></span> 08-Mar-2022
                        </p>
                        <p>The following article provides some very specific tips for a....</p>
                      </div>
                    </div>
                  </a>
                </div>


                <div>
                  <a href="https://stage.indevjobs.org/career/career-counsel/3-ways-to-find-quality-it-professionals-in-2022">
                    <div class="job-list article">
                      <div class="job-img">
                        <div>
                          <img src="https://stage.indevjobs.org/public/storage/story/thumbnail/img-1652944997-6285f0650978d.png" />
                        </div>
                      </div>
                      <div class="job-data">
                        <h4>3 Ways to Find Quality IT Professionals in 2022 </h4>
                        <p class="tags">
                          <span><i class="fa fa-user"></i></span> Editor
                          <span><i class="fa fa-calendar"></i></span> 16-Feb-2022
                        </p>
                        <p>The following article provides some very specific tips for a....</p>
                      </div>
                    </div>
                  </a>
                </div>


                <div>
                  <a href="https://stage.indevjobs.org/career/career-counsel/online-job-opportunities-for-students-in-development-sector">
                    <div class="job-list article">
                      <div class="job-img">
                        <div>
                          <img src="https://stage.indevjobs.org/public/storage/story/thumbnail/img-1653044705-628775e174ba0.jpg" />
                        </div>
                      </div>
                      <div class="job-data">
                        <h4>Online Job Opportunities for Students in Development Sector </h4>
                        <p class="tags">
                          <span><i class="fa fa-user"></i></span> Richard Smith
                          <span><i class="fa fa-calendar"></i></span> 04-Apr-2018
                        </p>
                        <p>The following article provides some very specific tips for a....</p>
                      </div>
                    </div>
                  </a>
                </div>


                <div>
                  <a href="https://stage.indevjobs.org/career/career-counsel/searching-and-creating-writer’s-inspiration">
                    <div class="job-list article">
                      <div class="job-img">
                        <div>
                          <img src="https://stage.indevjobs.org/public/storage/story/thumbnail/img-1652101326-627910ce831a0.png" />
                        </div>
                      </div>
                      <div class="job-data">
                        <h4>Tips on Searching and Creating Your Writer’s Inspiration </h4>
                        <p class="tags">
                          <span><i class="fa fa-user"></i></span> Editor
                          <span><i class="fa fa-calendar"></i></span> 22-Jun-2020
                        </p>
                        <p>The following article provides some very specific tips for a....</p>
                      </div>
                    </div>
                  </a>
                </div>


                <div>
                  <a href="https://stage.indevjobs.org/career/career-counsel/6-steps-for-getting-a-career-in-the-development-sector">
                    <div class="job-list article">
                      <div class="job-img">
                        <div>
                          <img src="https://stage.indevjobs.org/public/storage/story/thumbnail/img-1652952860-62860f1c874ae.jpg" />
                        </div>
                      </div>
                      <div class="job-data">
                        <h4>6 Steps for Getting a Career in the Development Sector </h4>
                        <p class="tags">
                          <span><i class="fa fa-user"></i></span> Diana Sims
                          <span><i class="fa fa-calendar"></i></span> 17-Apr-2021
                        </p>
                        <p>The following article provides some very specific tips for a....</p>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div> -->

            </div>




        </div>
        <div class="row">
        <div class="col-md-9">
            <div class="pagination-box">
                <div>
                    <h5>Page 1 of 2 </h5>
                </div>
                <div>
                    <ul>
                        <li><a class="button secondary url owl_nav disabled" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="active"><a class="button secondary owl_nav active" href="">1</a></li>
                        <li><a class="button secondary owl_nav" href="">2</a></li>
                        <li><a class="button secondary owl_nav" href=""><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </div>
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
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/111armani.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/111tsp.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/111zoa.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/1111cu.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/1111ippf.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/1111mc.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/1111oi.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/1111tkcp.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/2222climate.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/123456usef.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/111armani.jpg" height="80px" width="300px" />
                            </a>
                        </div>
                        <div class="partner-box">
                            <a href="#">
                                <img src="https://stage.indevjobs.org/public/assets/images/partners/111tsp.jpg" height="80px" width="300px" />
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>



        <script>
            $(document).ready(function() {
                $("#country").change(function() {
                    var country_id = $(this).val();
                    $.ajax({
                        url: "https://stage.indevjobs.org/getCountryStateList",
                        method: "POST",
                        data: {
                            _token: "ZAzr2Aaf7YXSa8z5tkTmTsBqyxAG49GSAq7pG89z",
                            id: country_id
                        },
                        success: function(response) {

                            $('#state').html(response);
                        }
                    });
                });
            });
        </script>
        <nav class="social">
            <ul>
                <li class="facebook"><a href="https://www.facebook.com/indevjobs.org/" target="_blank">Facebook<i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                <li class="linkedin"><a href="https://www.linkedin.com/company/indevjobs/" target="_blank">Linkedin<i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
            </ul>
        </nav>


        @endsection