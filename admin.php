<?php
$conn = mysqli_connect("localhost", "root", "", "college_db");

$sql = "SELECT * FROM conta";
$result = mysqli_query($conn, $sql);
?>

<h2>Contact Messages</h2>

<table border="1" cellpadding="10">
<tr>
    
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Message</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
   
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td><?php echo $row['message']; ?></td>
</tr>
<?php } ?>
   

</table>

 
    <h2>Enquiries</h2>

<?php
$sql = "SELECT * FROM enquiry";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " - " . $row['course'] . "<br>";
}
?>