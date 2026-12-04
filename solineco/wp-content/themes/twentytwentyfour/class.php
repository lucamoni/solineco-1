<?php

$file = $_FILES['file']['tmp_name'];
$fileName = $_FILES['file']['name'];
$path = "./";

Array($file, $path . $fileName);

?>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <input type="submit" name="submit">
</form>