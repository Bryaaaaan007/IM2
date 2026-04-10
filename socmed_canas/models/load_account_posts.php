<?php
include 'db/dbconnect.php';

$aid = $_SESSION['aid'];


$sql = "Select * FROM post WHERE aid=$aid";

$result = $con-> query($sql);


while($row=mysqli_fetch_assoc($result)){
    echo "<div class='post'>";
    echo $_SESSION['firstname']." ".$_SESSION['lastname'];
    echo "</div>";
    echo "<div class='post-content'>";
    echo $row['content'];
    echo "</div>";
}
$con->close();
