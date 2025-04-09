<?php
session_start();
define('hostname','localhost');
define('username','ucwiqbpq4sixb');
define('password','H%13(]z2yr1o');
define('database','dbvjdjerpnjg1a');

$conn = mysqli_connect(hostname,username,password,database) or die(mysqli_error());
mysqli_set_charset($conn,"utf8");

if(!$conn)
{
    echo "Connection failed.......!";
}

error_reporting(0);

/* function base_url(){
	return "http://localhost/cspro/";
} */

?>





<!DOCTYPE html>
<html>

<head>

	<meta content="initial-scale=1,
		maximum-scale=1, user-scalable=0"
		name="viewport" />

	<meta name="viewport"
		content="width=device-width" />

	<!--Datatable plugin CSS file -->
	<link rel="stylesheet" href=
"https://cdn.datatables.net/1.10.22/css/jquery.dataTables.min.css" />

	<!--jQuery library file -->
	<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"> </script>

	<!--Datatable plugin JS library file -->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"> </script>
</head>

<body>
	<h2>
		Multiple tables operations
		using jQuery Datatables
	</h2>

	<!--HTML tables with student data-->
	<table id="sss" class="display" style="width:100%">
		<thead>
			<tr>
				<th>scholarship_name</th>
				<th>eligibility</th>
				<th>description</th>
				<th>app_sel_procedure</th>
				<th>document</th>
				<th>date_deadlines</th>
				<th> source_url</th>
				<th> amount</th>
				<th>Country_name</th>
				<th>Durations</th>
				<th>Subject</th>
				<th>Sponser</th>
				<th>Courese</th>
			</tr>
		</thead>

		<tbody>
		<?php
			$getData = mysqli_query($conn,"select `scholarships`.`scholarship_name`, `scholarships`.`eligibility`, `scholarships`.`description`,`scholarships`.`app_sel_procedure`,`scholarships`.`document`,`scholarships`.`date_deadlines`,`scholarships`.`source_url`, `scholarships`.`amount`,GROUP_CONCAT(DISTINCT countries.name) as Country_name,GROUP_CONCAT(DISTINCT durations.duration_value) as Durations,GROUP_CONCAT(DISTINCT subjects.subject_name) as Subject ,GROUP_CONCAT(DISTINCT sponsors.sponsor_name) as Sponser,GROUP_CONCAT(DISTINCT courses.qualification_name) as Courese from `scholarships` INNER JOIN scholarship_countries ON  scholarship_countries.scholarship_id=scholarships.scholarship_id INNER JOIN countries ON scholarship_countries.country_id=countries.id INNER JOIN scholarship_durations ON scholarship_durations.scholarship_id=scholarships.scholarship_id INNER JOIN durations ON durations.duration_id=scholarship_durations.duration_id INNER JOIN scholarship_subjects ON scholarship_subjects.scholarship_id=scholarships.scholarship_id INNER JOIN subjects ON subjects.subject_id=scholarship_subjects.subject_id INNER JOIN scholarship_sponsors ON scholarship_sponsors.scholarship_id=scholarships.scholarship_id INNER JOIN sponsors ON sponsors.sponsor_id=scholarship_sponsors.sponsor_id INNER JOIN scholarship_qualifications ON scholarship_qualifications.scholarship_id=scholarships.scholarship_id INNER JOIN courses ON courses.qualification_id=scholarship_qualifications.qualification_id GROUP BY scholarships.scholarship_id");
			while($data = mysqli_fetch_object($getData)){ ?>
			
				<tr>
					<td><?=$data->scholarship_name?></td>
					<td><?=$data->eligibility?></td>
					<td><?=$data->description?></td>
					<td><?=$data->app_sel_procedure?></td>
					<td><?=$data->document?></td>
					<td><?=$data->date_deadlines?></td>
					<td><?=$data->source_url?></td>
					<td><?=$data->amount?></td>
					<td><?=$data->Country_name?></td>
					<td><?=$data->Durations?></td>
					<td><?=$data->Subject?></td>
					<td><?=$data->Sponser?></td>
					<td><?=$data->Courese?></td>
				</tr>
			<?php
				
			}

		?>
		</tbody>
	</table>
	<br />


	<script>
		/* Initialization of datatables */
		// $(document).ready(function () {
			// $('table.display').DataTable();
		// });
		
		$(document).ready(function() {
			$('#sss').DataTable( {
				dom: 'Bfrtip',
				buttons: [
					'copy', 'csv', 'excel', 'pdf', 'print'
				]
			} );
		} );
	</script>
	
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"> </script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.colVis.min.js"></script>
</body>

</html>
