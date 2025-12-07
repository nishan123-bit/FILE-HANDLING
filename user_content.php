<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $file_name = $_POST['file_name'];
    $file_content=$_POST['content'];

    if(file_exists('files' . 'txt')){
        $file= fopen("$file_name.txt", "a")or die("file doesnot exists");
        fwrite($file, $file_content);
        fwrite($file);
    }else{
        $file = fopen("files/$file_name.txt", "w");
        fwrite($file, $file_content);
        fclose($file);
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        File name: <input type="text" name="file_name" id="file_name"><br>
        Content: <textarea name="content" id="content" rows="10" cols="10"></textarea><br>
        <input type="submit" value="Create">

    </form>
    
</body>
</html>