<?php 

include('config/db_connect.php');


// // connecting the database

// $conn = mysqli_connect ('localhost' , 'Kumail' , 'Ravi@5818', 'chacha_saloon');

// if(!$conn ){
//     echo 'Connection error:'. mysqli_connect_error(); 
// }



// write query for all pizzas
    $sql = 'SELECT title, ingredients, id FROM haircuts ORDER BY created_at';

    // get the result set (set of rows)
    $result = mysqli_query($conn, $sql);

    // fetch the resulting rows as an array
    $haircuts = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // free the $result from memory (good practise)
    mysqli_free_result($result);

    // close connection
    mysqli_close($conn);

    // print_r($haircuts);

      // (explode(',', $haircuts[0]['ingredients']));




// include('ninjas.php');
    
//     // require('ninjass.php');

//     include 'ninjas.php';

//     require 'ninjas.php';

//     echo 'end of php';





// $name = 'yoshi';
// $age = 40;

// echo $name;
// echo $age;


//  define('NAME', 'Ali');

// $stringOne = 'my email is ';
// $stringTwo = 'jj@123.com ';

// // echo $stringOne.$stringTwo;
// echo "<br>";

// // $name = 'kami';

// // echo "my name is $name";
// // echo '<br>';

// // echo 'the world is yours ';
// // echo "<br>";

// // echo "i love \"you\"";
// // echo strlen($name);

// // // echo "<br>";
// // // echo strtoupper($name);
// // // echo "<br>";
// // // echo str_replace('k','r',$name);

// // $AGES  = [40,30,30];
// // print_r($AGES);

// // $blogs = [
// // ['title'=> 'mario','author'=> 'party', 'content'=>'lorem', 'likes'=> 59],
// // ['title'=> 'reza', 'author'=>'gotta', 'content'=>'ipsum' , 'likes'=> 45]


// // ] ;

// // print_r($blogs);

// // $popped = array_pop($blogs);

// // print_r($popped);


// $products = [
//         ['name' => 'shiny star', 'price' => 20],
//         ['name' => 'green shell', 'price' => 10],
//         ['name' => 'red shell', 'price' => 15],
//         ['name' => 'gold coin', 'price' => 5],
//         ['name' => 'lightning bolt', 'price' => 40],
//         ['name' => 'banana skin', 'price' => 2]
//     ];




// // comparisons & booleans (true or false)
//     //echo true // echo's "1"
//     //echo false // echo's ""

//     // numbers
//     //echo 5 < 10;
//     //echo 5 > 10;
//     //echo 5 == 10;
//     //echo 10 == 10;
//     //echo 5 != 10;
//     echo 5 <= 5;
//     //echo 5 >= 5;

//     // strings
//     //echo 'shaun' < 'yoshi';
//     //echo 'shaun' > 'yoshi';
//     //echo 'shaun' > 'Shaun';
//     //echo 'mario' == 'mario';
//     //echo 'mario' == 'Mario';

//     // loose vs strict equal comparison

//     //echo 5 == '5';
//     //echo 5 === '5';
//     //echo 5 === 5;

//     //echo true == 1;
//     // echo true === 1;


//     // conditional statements
    
//     // $price = 20;

//     // if($price < 30){
//     //  echo 'if condition met';
//     // } elseif($price === 20) {
//     //  echo 'elseif condition met';
//     // } else {
//     //  echo 'condition not met';
//     // }


//     foreach($products as $product){

//          if($product['price'] < 15 && $product['price'] > 2){
//           echo $product['name'] . '<br />';
//          }

//          if($product['price'] > 20 || $product['price'] < 10){
//           echo $product['name'] . '<br />';
//         }

//     }



//     // // functions

//     // function sayHello($name = 'shaun', $time = 'morning'){
//     //     // echo "Good $time, $name";
//     // }

//      // sayHello();
//     //sayHello('mario');
//     // sayHello('yoshi', 'night');

//     function formatProduct($product){
//          // echo "{$product['name']} costs £{$product['price']} to buy <br />";
        
//         return "The {$product['name']} costs £{$product['price']} to buy <br />";
//     }
    
//     formatProduct(['name' => 'gold star', 'price' => 20]);

//     $formatted = formatProduct(['name' => 'gold star', 'price' => 20]);
//     echo $formatted;




// // variable scope

//     // local vars

//     // function myFunc(){
//     //     $price = 10;
//     //     echo $price;
//     // }

//     // // myFunc();
//     // // echo $price;

//     // function myFuncTwo($age){
//     //     echo $age;
//     // }

//     // myFuncTwo(25);
//     // echo $age;

//     // global variables

//     $name = 'mario';

//     function sayHello(){
//      global $name;  
//      $name = 'yoshi';
//      echo "hello $name ";
//     }

//     //  sayHello();
//     // echo $name;

//     function sayBye(&$name){
//         $name = 'wario';
//         echo "bye $name ";
//     }


//     sayBye($name);
    


?>


<!DOCTYPE html>
<html lang="en">

<?php include ('Templates/header.php');?>


    <h4 class="center grey-text">Haircuts!</h4>

    <div class="container">
        <div class="row">

            <?php foreach($haircuts as $haircut):?>

                <div class="col s6 md3">
                    <div class="card z-depth-0">

                     

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 20" fill="currentColor" class="haircut">
  <path fill-rule="evenodd" d="M2.25 6.665c.969.56 2.157.396 2.94-.323l.359.207c.34.196.777.02.97-.322.19-.337.115-.784-.22-.977l-.359-.207a2.501 2.501 0 1 0-3.69 1.622ZM4.364 5a1 1 0 1 1-1.732-1 1 1 0 0 1 1.732 1ZM8.903 5.465a2.75 2.75 0 0 0-1.775 1.893l-.375 1.398-1.563.902a2.501 2.501 0 1 0 .75 1.3L14.7 5.9a.75.75 0 0 0-.18-1.374l-.782-.21a2.75 2.75 0 0 0-1.593.052L8.903 5.465ZM4.365 11a1 1 0 1 1-1.732 1 1 1 0 0 1 1.732-1Z" clip-rule="evenodd" />
  <path d="M8.892 10.408c-.052.03-.047.108.011.128l3.243 1.097a2.75 2.75 0 0 0 1.593.05l.781-.208a.75.75 0 0 0 .18-1.374l-2.137-1.235a1 1 0 0 0-1 0l-2.67 1.542Z" />
</svg>


                        <div class="card-content center">


                            <h6><?php echo htmlspecialchars($haircut['title']); ?></h6>
                            <!-- <div><?php echo htmlspecialchars($haircut['ingredients']); ?></div> -->

                            <ul class="grey-text">
                                <?php foreach(explode(',', $haircut['ingredients']) as $ing) :?>
                                    <li><?php echo htmlspecialchars($ing); ?></li>
                                <?php endforeach ?>
                            </ul>


                        </div>
                        <div class="card-action right-align">
                            <a class="brand-text" href="details.php?id=<?php echo $haircut['id'] ?>">more info</a>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?> 

           <!--  <?php if(count($haircuts) >= 3): ?>
                <p>There is more than 3 haricuts</p>
            <?php else: ?>
                <p>There are fewer than 3 haircuts</p>
            <?php endif; ?> -->

        </div>
    </div>


<?php include ('Templates/footer.php');?>























 <!-- Embedded php inside html 

<h1><?php echo 'hello, ninjas I love you'; ?></h1>
<div><?php echo NAME; ?></div> 

 // Experiencing for loops

<h1>Products</h1>
    <ul>
        <?php foreach($products as $product){ ?>
            <h3><?php echo $product['name']; ?></h3>
            <p>£<?php echo $product['price'];
            echo '<br/>' ?></p>
        <?php } ?>
    </ul>


    <ul>
            <?php foreach($products as $product){ ?>
                <?php if($product['price'] > 15){ ?>
                    <li><?php echo $product['name'] ?></li>
                <?php } ?>
            <?php } ?>
        </ul>


            <?php include('content.php'); ?>
    <?php include('content.php'); ?> -->


    
</body>
</html>