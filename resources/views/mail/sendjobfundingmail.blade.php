<table width="100%" border="0" cellspacing="0" cellpadding="2" style="max-width:832px">
    <tbody>
      <tr style="font-size:15px">				
        <td>
          <br>
          Dear {{ $user['name'] }},
           <br><br>
          Greetings of the day!
        </td>			
      </tr>			
      <tr style="font-size:15px">				
        <td style="font-size: 15px;font-weight: bold;">
          Explore new jobs & funding opportunities based on your profile			
          <br> 
          <br>
        </td>			
      </tr>						
      <tr>				
        <td>
          <table cellspacing="0" cellpadding="0" style="width:832px;border:1px solid rgb(223,223,223)">						
            <thead>							
              <tr style="background-color:rgb(249,249,249)">								
                <td style="width:75%;line-height:14px;text-transform:uppercase;border-right:1px solid rgb(223,223,223);border-bottom:1px solid rgb(223,223,223)" align="left" valign="middle">
                  <p style="margin-left:9px;float:left;font-size:16px;font-stretch:normal;color:rgb(155,155,155)">										
                    <b>Matching jobs opportunities 
                    </b>									
                  </p>
                </td>								
                <td style="width:25%;line-height:14px;text-transform:uppercase;border-bottom:1px solid rgb(223,223,223)" valign="middle">
                  <p style="font-size:16px;font-stretch:normal;text-align:center;color:rgb(155,155,155)">										
                    <b>Apply by
                    </b>									
                  </p>
                </td>							
              </tr>						
            </thead>						
            <tbody>
  
               @foreach($jobs as $jobdata)
              <tr>	
                <td width="75%" style="border-right:1px solid rgb(223,223,223);border-bottom:1px solid rgb(223,223,223);padding-bottom:5px">
                  <table width="100%">			
                    <tbody>				
                      <tr>					
                        <td width="60%;" style="color:rgb(105,105,105);font-size:15px">{{ $jobdata['title'] }}, {{ $jobdata['org_name'] }} 
                        </td>				
                      </tr>							
                      <tr>					
                        <td width="60%;" style="color:rgb(105,105,105);padding-top:7px;font-size:15px">{{ $jobdata['state_name']}}, {{ $jobdata['count_name'] }}
                        </td>
                        <td align="right" style="color:rgb(105,105,105); font-size:15px;padding-top:7px">
                          Experience:
                          {{ $jobdata['exp_name'] }}
                          <br>
                        </td>				
                      </tr>			
                    </tbody>		
                  </table>
                </td>	
                <td style="width:25%;color:rgb(65,81,94);text-align:center;border-bottom:1px solid rgb(223,223,223);padding-bottom:5px">
                  <p style="font-size:15px;font-stretch:normal;line-height:23px">			
                    <span>{{ date('d-M-Y', strtotime($jobdata['closing_date']))  }}
                      {{-- <span>{{ $jobdata['closing_date'] }} --}}
                    </span>
                    <br>			
                    <br>
                    <span style="color:rgb(105,105,105)"><a href="{{ route('jobdetails',$jobdata['slug']) }}">View</a>
                    </span>		
                  </p>
                </td>
              </tr>
                @endforeach
            </tbody>					
          </table>

          <table cellspacing="0" cellpadding="0" style="width:832px;border:1px solid rgb(223,223,223); margin-top:3%">						
            <thead>							
              <tr style="background-color:rgb(249,249,249)">								
                <td style="width:75%;line-height:14px;text-transform:uppercase;border-right:1px solid rgb(223,223,223);border-bottom:1px solid rgb(223,223,223)" align="left" valign="middle">
                  <p style="margin-left:9px;float:left;font-size:16px;font-stretch:normal;color:rgb(155,155,155)">										
                    <b>Matching funding opportunities
                    </b>									
                  </p>
                </td>								
                <td style="width:25%;line-height:14px;text-transform:uppercase;border-bottom:1px solid rgb(223,223,223)" valign="middle">
                  <p style="font-size:16px;font-stretch:normal;text-align:center;color:rgb(155,155,155)">										
                    <b>Apply by
                    </b>									
                  </p>
                </td>							
              </tr>						
            </thead>						
            <tbody>
              
               @foreach($fundings as $jobdata)
              <tr>	
                <td width="75%" style="border-right:1px solid rgb(223,223,223);border-bottom:1px solid rgb(223,223,223);padding-bottom:5px">
                  <table width="100%">			
                    <tbody>				
                      <tr>					
                        <td width="60%;" style="color:rgb(105,105,105);padding-top:10px;font-size:15px">{{ $jobdata['title'] }}, {{ $jobdata['agency_name'] }}
                        </td>				
                      </tr>				
                      <tr>					
                        <td width="60%;" style="color:rgb(105,105,105);padding-top:3px;font-size:15px"> {{ $user['count_name'] }}
                        </td>					
                        <td align="right" style="color:rgb(105,105,105); font-size:15px">
                          Work Area:
                          {{ $jobdata['work_area'] }}
                          <br>
                        </td>		
                      </tr>			
                    </tbody>		
                  </table>
                </td>	
                <td style="width:25%;color:rgb(65,81,94);text-align:center;border-bottom:1px solid rgb(223,223,223);padding-bottom:5px">
                  <p style="font-size:15px;font-stretch:normal;line-height:23px">			
                    <span>{{ date('d-M-Y', strtotime($jobdata['closing_date']))  }}
                    </span>
                    <br>			
                    <br>
                    <span style="color:rgb(105,105,105)"><a href="{{ route('fundingdetails',$jobdata['slug']) }}">View</a>
                    </span>		
                  </p>
                </td>
              </tr>
        @endforeach
            </tbody>					
          </table>
        </td>			
      </tr>
      <tr>				
        <td style="color:#555555;padding:10px 0 0 0;font-size:13px">				
          {{-- <span>If you'd like to unsubscribe and stop receiving these emails, click here. <a href="{{url('/unsubscribe-job-alert/'.$user['sub_id'])}}">Unsubscribe</a>
          </span> --}}
          <br>				
          <br>Thanks &amp; Regards,
          <br> 
          <br>IndevJobs Team
           
        </td>			
      </tr>			
      <tr>				
        <td>
        </td>			
      </tr>		
    </tbody>
  </table>
<div width='100%' style="text-align:center"><span > <a href="{{url('/unsubscribe-job-alert/'.$user['sub_id'])}}">Unsubscribe</a> </span></div>