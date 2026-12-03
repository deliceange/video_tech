<?php
   include 'connect.php';
   $select = mysqli_query($connect,"select user.fname,user.lname,user.email,
   user.pic,lecture.phone,lecture.l_id from user inner join lecture on lecture.userid=user.user_id");
?>

<table border>

<tr>
    <th>full name</th>
    <th>email</th>
    <th>picture</th>
    <th>phone</th>
    <th colspan="2">action</th>
</tr>
<?php
while($row= mysqli_fetch_array($select)){
?>
<tr>
    <td><?php echo $row['fname']." ".$row['lname']?></td>
    <td><?php echo $row['email']?></td>
    <td><img src="./image/<?php echo $row['pic']?>" width="50" height="50" alt="" srcset=""></td>
    <td><?php echo $row['phone']?></td>
    <td><a href="updatejoin.php?id=<?php echo $row['l_id']?>">update</a></td>
</tr>
<?php } ?>
</table>