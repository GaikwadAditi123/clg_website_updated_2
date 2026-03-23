<?php

if(isset($_POST['upload'])) {

    $file = $_FILES['banner']['name'];
    $temp = $_FILES['banner']['tmp_name'];

    move_uploaded_file($temp, "banners/".$file);

    echo "Banner Uploaded Successfully!";
}

?>

<form action="" method="post" enctype="multipart/form-data">
    <h2>Upload Banner</h2>
    <input type="file" name="banner">
    <input type="submit" name="upload" value="Upload">
</form>