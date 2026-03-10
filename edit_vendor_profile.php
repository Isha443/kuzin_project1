
<?php 
if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ''){
    $imgName = time().'_'.$_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/vendors/$imgName");

    mysqli_query($conn,"
        UPDATE vendors 
        SET profile_image='$imgName' 
        WHERE id=$vendor_id
    ");
}
?>