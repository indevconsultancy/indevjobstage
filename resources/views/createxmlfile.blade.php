 <?php
 print_r($results);
 die();
    foreach($results as $value ) {
      echo "https://indevjobs.org/jobs/".$value['slug'];
      echo "<br>";
        } 
        //file_puts_contents('xmlfiles/file.txt', print_r($results, true));
        //file_put_contents('xmlfiles/array.txt', var_export($results, TRUE));
        ?>