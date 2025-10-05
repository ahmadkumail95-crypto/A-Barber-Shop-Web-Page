php

<?php

// connecting the database

$conn = mysqli_connect ('localhost' , 'Kumail' , 'Ravi@5818', 'chacha_saloon');

if(!$conn ){
    echo 'Connection error:'. mysqli_connect_error(); 
}

?>