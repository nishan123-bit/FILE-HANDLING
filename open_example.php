<?php
// //display all content of a file
// try{
// readfile("info.txt");
// }catch (Exception $e){



// }
$file= fopen("info.txt", mode:"r")or die("File doesnot exists");

fwrite($file, "hello ram\n");
fwrite($file, "hello shyam\n");

while(!feof($file)){
    echo fgetc($file);
   // echo("\n");
}
echo fgetc($file);
echo fgetc($file);
echo fgetc($file);



fclose($file);



?>