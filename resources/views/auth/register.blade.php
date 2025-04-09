@extends('front.layouts.master')
@section('content')
<style>
.ijobs_filter-box1 {
   
    padding: 15px;
    border-radius: 8px;
    
    background-color: #2584b0;
    font-size: 120%;
    font-weight: bold;
    padding: 8px;
    color: #fff;
    float: left;
    width: 100%;
    box-shadow: 0px 0px 10px rgb(0 0 0 / 10%);
}
    </style>
<div class="ijobs_first_sidebar_main_wrapper">  
    <div class="container mt-3">
        <div class="row">

            <div class="col-md-9">

           
                     <div class="ijobs_filter-box1">
                    <h2 style="color:white; font-weight: bold; font-size:large;">Registration Form</h2>
                </div>
            

       
                 <div class="ijobs_filter-box">
                   
                  <div class="text-left">

      <form method="post" action="#">
          <div class="col-lg-12">

            <div class="form-group">
                    <label class="col-form-label">Full Name<span class="form-required" title="This field is required."></span>*</label>
                    <input type="text" class="form-control" required=""  name="name">
                     <span>Spaces are allowed; punctuation is not allowed except for periods, hyphens, apostrophes, and underscores</span>
                </div>

                <div class="form-group">
                    <label class="col-form-label">Email Address<span class="form-required" title="This field is required.">*</span></label>
                    <input type="text" class="form-control" required=""  name="name">
                   <span> A valid e-mail address. All e-mails from the system will be sent to this address. The e-mail address is not made public and will only be used if you wish to receive a new password or wish to receive certain news or notifications by e-mail.</span>
                </div>

             <div class="form-group">
                    <label class="col-form-label">Mobile Number<span class="form-required" title="This field is required.">*</span></label>
                    <input type="text" class="form-control" required=""  name="name">
                </div>

                <div class="form-group">
                    <label class="col-form-label">Date of Birth<span class="form-required" title="This field is required.">*</span></label>
                    <input type="date" class="form-control" required=""  name="name">
                </div>

                       <div class="form-group">
                                <label class="col-form-label">Gender</label>
                                <select class="form-control" name="sector">
                                    <option value="" disabled selected>- Select a Value -</option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                     <option value="3">Other</option>
                                </select>
                            </div>




                            <div class="form-group">
                                <label class="col-form-label">Country</label>
                                <select class="form-control">
                                    <option value="_none">- Select a value -</option><option value="8">Afghanistan</option><option value="2832">kosovo</option><option value="9">Albania</option><option value="10">Algeria</option><option value="11">American Samoa</option><option value="12">Andorra</option><option value="13">Angola</option><option value="14">Anguilla</option><option value="15">Antigua and Barbuda</option><option value="16">Argentina</option><option value="17">Armenia</option><option value="18">Aruba</option><option value="19">Australia</option><option value="20">Austria</option><option value="21">Azerbaijan</option><option value="22">Bahamas</option><option value="23">Bahrain</option><option value="24">Bangladesh</option><option value="25">Barbados</option><option value="26">Belarus</option><option value="27">Belgium</option><option value="28">Belize</option><option value="29">Benin</option><option value="30">Bermuda</option><option value="31">Bhutan</option><option value="32">Bolivia</option><option value="33">Bosnia-Herzegovina</option><option value="34">Botswana</option><option value="35">Bouvet Island</option><option value="36">Brazil</option><option value="37">Brunei</option><option value="38">Bulgaria</option><option value="39">Burkina Faso</option><option value="40">Burundi</option><option value="41">Cambodia</option><option value="42">Cameroon</option><option value="43">Canada</option><option value="44">Cape Verde</option><option value="45">Cayman Islands</option><option value="46">Central African Republic</option><option value="47">Chad</option><option value="48">Chile</option><option value="49">China</option><option value="50">Christmas Island</option><option value="51">Cocos (Keeling) Islands</option><option value="52">Colombia</option><option value="53">Comoros</option><option value="54">Congo</option><option value="55">Cook Islands</option><option value="56">Costa Rica</option><option value="57">Croatia</option><option value="58">Cuba</option><option value="59">Cyprus</option><option value="60">Czech Republic</option><option value="61">Denmark</option><option value="62">Djibouti</option><option value="63">Dominica</option><option value="64">Dominican Republic</option><option value="65">Ecuador</option><option value="66">Egypt</option><option value="67">El Salvador</option><option value="68">Equatorial Guinea</option><option value="69">Eritrea</option><option value="70">Estonia</option><option value="71">Ethiopia</option><option value="72">Falkland Islands</option><option value="73">Faroe Islands</option><option value="74">Fiji</option><option value="75">Finland</option><option value="76">France</option><option value="77">French Guiana</option><option value="78">Gabon</option><option value="79">Gambia</option><option value="80">Georgia</option><option value="81">Germany</option><option value="82">Ghana</option><option value="83">Gibraltar</option><option value="84">Greece</option><option value="85">Greenland</option><option value="86">Grenada</option><option value="87">Guadeloupe</option><option value="88">Guam</option><option value="89">Guatemala</option><option value="90">Guinea</option><option value="91">Guinea Bissau</option><option value="92">Guyana</option><option value="93">Haiti</option><option value="94">Holy See</option><option value="95">Honduras</option><option value="96">Hong Kong</option><option value="97">Hungary</option><option value="98">Iceland</option><option value="5">India</option><option value="99">Indonesia</option><option value="100">Iran</option><option value="101">Iraq</option><option value="102">Ireland</option><option value="103">Israel</option><option value="104">Italy</option><option value="105">Ivory Coast</option><option value="106">Jamaica</option><option value="107">Japan</option><option value="108">Jordan</option><option value="109">Kazakhstan</option><option value="110">Kenya</option><option value="111">Kiribati</option><option value="112">Kuwait</option><option value="113">Kyrgyzstan</option><option value="114">Laos</option><option value="115">Latvia</option><option value="116">Lebanon</option><option value="117">Lesotho</option><option value="118">Liberia</option><option value="119">Libya</option><option value="120">Liechtenstein</option><option value="121">Lithuania</option><option value="122">Luxembourg</option><option value="123">Macau</option><option value="124">Macedonia</option><option value="125">Madagascar</option><option value="126">Malawi</option><option value="127">Malaysia</option><option value="128">Maldives</option><option value="129">Mali</option><option value="130">Malta</option><option value="131">Marshall Islands</option><option value="132">Martinique</option><option value="133">Mauritania</option><option value="134">Mauritius</option><option value="135">Mayotte</option><option value="136">Mexico</option><option value="137">Micronesia</option><option value="138">Moldova</option><option value="139">Monaco</option><option value="140">Mongolia</option><option value="141">Montenegro</option><option value="142">Montserrat</option><option value="143">Morocco</option><option value="144">Mozambique</option><option value="145">Myanmar</option><option value="146">Namibia</option><option value="147">Nauru</option><option value="148">Nepal</option><option value="149">Netherlands</option><option value="150">Netherlands Antilles</option><option value="151">New Caledonia</option><option value="152">New Zealand</option><option value="153">Nicaragua</option><option value="154">Niger</option><option value="155">Nigeria</option><option value="156">Niue</option><option value="157">Norfolk Island</option><option value="158">North Korea</option><option value="159">Northern Mariana Islands</option><option value="160">Norway</option><option value="161">Oman</option><option value="162">Pakistan</option><option value="163">Palau</option><option value="164">Panama</option><option value="165">Papua New Guinea</option><option value="166">Paraguay</option><option value="167">Peru</option><option value="168">Philippines</option><option value="169">Pitcairn Island</option><option value="170">Poland</option><option value="171">Polynesia</option><option value="172">Portugal</option><option value="173">Puerto Rico</option><option value="174">Qatar</option><option value="175">Reunion</option><option value="176">Romania</option><option value="177">Russia</option><option value="178">Rwanda</option><option value="179">Saint Helena</option><option value="180">Saint Kitts and Nevis</option><option value="181">Saint Lucia</option><option value="182">Saint Pierre and Miquelon</option><option value="183">Saint Vincent and Grenadines</option><option value="184">Samoa</option><option value="185">San Marino</option><option value="186">Sao Tome and Principe</option><option value="187">Saudi Arabia</option><option value="188">Senegal</option><option value="189">Serbia</option><option value="190">Seychelles</option><option value="191">Sierra Leone</option><option value="192">Singapore</option><option value="193">Slovakia</option><option value="194">Slovenia</option><option value="195">Solomon Islands</option><option value="196">Somalia</option><option value="197">South Africa</option><option value="198">South Georgia and South Sandwich Islands</option><option value="199">South Korea</option><option value="200">South Sudan</option><option value="201">Spain</option><option value="202">Sri Lanka</option><option value="203">Sudan</option><option value="204">Suriname</option><option value="205">Svalbard and Jan Mayen Islands</option><option value="206">Swaziland</option><option value="207">Sweden</option><option value="208">Switzerland</option><option value="209">Syria</option><option value="210">Taiwan</option><option value="211">Tajikistan</option><option value="212">Tanzania</option><option value="213">Thailand</option><option value="214">Timor-Leste</option><option value="215">Togo</option><option value="216">Tokelau</option><option value="217">Tonga</option><option value="218">Trinidad and Tobago</option><option value="219">Tunisia</option><option value="220">Turkey</option><option value="221">Turkmenistan</option><option value="222">Turks and Caicos Islands</option><option value="223">Tuvalu</option><option value="224">Uganda</option><option value="225">Ukraine</option><option value="226">United Arab Emirates</option><option value="227">United Kingdom</option><option value="228">United States</option><option value="229">Uruguay</option><option value="230">Uzbekistan</option><option value="231">Vanuatu</option><option value="232">Venezuela</option><option value="233">Vietnam</option><option value="234">Virgin Islands</option><option value="235">Wallis and Futuna Islands</option><option value="236">Yemen</option><option value="237">Zambia</option><option value="238">Zimbabwe</option></select>
                            </div>
                       

                <div class="form-group">
                                <label class="col-form-label">Skill Sets<span class="form-required" title="This field is required.">*</span></label>
                                <select multiple="multiple" name="Sector" class="form-control">
                                    <option value="334">Business Development/ Resource Mobilization</option><option value="2862">Corporate Social Responsibility (CSR)</option><option value="2605">Education Advising</option><option value="2604">Education Management</option><option value="335">Finance and Accounts</option><option value="2462">Fundraising</option><option value="336">HR and Admin</option><option value="337">IT and ICT</option><option value="338">Media and Communication</option><option value="339">Monitoring and Evaluation</option><option value="333">Policy/ Advocacy and Campaign</option><option value="2831">Project Management</option><option value="340">Project/ Programme Management</option><option value="341">Research and Analysis</option><option value="377">Strategic Alliances</option><option value="342">Training and Capacity Building</option></select>
                                </select>
                                <span>Hold ctrl Key to select multiple skill set</span>
        
                            </div>
                    


                                    <div class="form-group">
                                <label class="col-form-label">Years of Experience</label>
                                <select class="form-control" name="sector">
                                    <option value="" disabled selected>- Select a value -</option>
                                    <option value="1">Fresher</option>
                                    <option value="2">0 to 2 years</option>
                                    <option value="3">3 to 5 years</option>
                                    <option value="1">6 to 10 years</option>
                                    <option value="2">Above 10 years</option>
                                    <option value="3">Above 20 years</option>
                              </select>
                            </div>

                                

                            <div class="form-group">
            <label class="col-form-label">Upload Image:</label>
            <input type="file" class="dropify" data-default-file=""  />
            <span>Your virtual face or picture. Pictures larger than 1024x1024 pixels will be scaled down.</span>
        </div>
        <div class="form-group">
            <label class="col-form-label">Upload CV:</label>
            <input type="file" class="dropify" data-default-file=""  />
            <span>Upload your Curriculum Vitae/ Resume/ Bio Data.
          Files must be less than 300 KB.
          Allowed file types: doc pdf docx.</span>
        </div>


<div class="row">
    <div class="col-md-12 text-right">
        <div class="form-group has-feedback">
            <button type="submit" name="Register" class="btn btn-primary btn-flat">Register My Profile</button>
            
        </div> 
    </div>
</div>
             
                        </div> 
                     
                     </form>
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
                                	<a href="#">
                                    <div class="job-list premium">
                                        <div class="job-img">
                                            <div>
                                                <img src="images/jobs/7.png"/>
                                            </div>
                                        </div>
                                        <div class="job-data">
                                            <h4>Senior Strategist - Sustainable Finance- Asia</h4>
                                            <p>The Sunrise Project, Tokyo, Japan</p>
                                        </div>
                                    </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                    <div class="job-list premium">
                                        <div class="job-img">
                                            <div>
                                                <img src="images/jobs/8.png"/>
                                            </div>
                                        </div>
                                        <div class="job-data">
                                            <h4>Land rights Specialist</h4>
                                            <p>ZOA, Apeldoorn, Netherlands</p>
                                        </div>
                                    </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                    <div class="job-list premium">
                                        <div class="job-img">
                                            <div>
                                                <img src="images/jobs/7.png"/>
                                            </div>
                                        </div>
                                        <div class="job-data">
                                            <h4>Senior Strategist - Sustainable Finance- Asia</h4>
                                            <p>The Sunrise Project, Tokyo, Japan</p>
                                        </div>
                                    </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                    <div class="job-list premium">
                                        <div class="job-img">
                                            <div>
                                                <img src="images/jobs/8.png"/>
                                            </div>
                                        </div>
                                        <div class="job-data">
                                            <h4>Land rights Specialist</h4>
                                            <p>ZOA, Apeldoorn, Netherlands</p>
                                        </div>
                                    </div>
                                    </a>
                                </div>
                            </div>
                        
                        	
                        </div>
                        
                    </div>
                </div>
                
                <div class="side-bar">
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
                </div>
                
                <div class="side-bar">
                	<div class="top-bar">
                    	<h3>Latest Articles</h3>
                    </div>
                	<div class="row">
                    	<div class="col-md-12">
                        	<div class="article-sld">
                            	<div>
                                	<a href="#">
                                        <div class="job-list article">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/articles/1.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>5 Tips for a Long-Lasting Career in Care    </h4>
                                                <p class="tags">
                                                    <span><i class="fa fa-user"></i></span> Maggie Hammond
                                                    <span><i class="fa fa-calendar"></i></span> July 21 2021
                                                </p>
                                                <p>The following article provides some very specific tips for a....</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div>
                                	<a href="#">
                                        <div class="job-list article">
                                            <div class="job-img">
                                                <div>
                                                    <img src="images/articles/1.jpg"/>
                                                </div>
                                            </div>
                                            <div class="job-data">
                                                <h4>5 Tips for a Long-Lasting Career in Care    </h4>
                                                <p class="tags">
                                                    <span><i class="fa fa-user"></i></span> Maggie Hammond
                                                    <span><i class="fa fa-calendar"></i></span> July 21 2021
                                                </p>
                                                <p>The following article provides some very specific tips for a....</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
         </div>
    </div>
    

@endsection