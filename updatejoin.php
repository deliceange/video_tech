
<?php
include 'connect.php';
if(!isset($_GET['id']))header("location:join.php");
$id  = $_GET['id'];

$select = mysqli_query($connect,"select user.fname,user.lname,user.email,
   user.pic,lecture.phone,lecture.l_id from user inner join 
   lecture on lecture.userid=user.user_id where lecture.l_id='$id'");
$row = mysqli_fetch_array($select);
?>



<h3> updte join</h3> <a href="join.php">back</a>
<form action="#" method="post" enctype="multipart/form-data" 
style="display:flex;flex-direction:column;gap:0.1pc;width:40%;margin:0 auto;padding:2pc 4pc;
       border:1px solid gray;box-sizing:border-box;max-height:30pc;overflow:auto">
    <label for="">first name</label>
    <input type="text" name="fname" id="" value="<?php echo $row['fname']?>"><br>
    <label for="">last name</label>
    <input type="text" name="lname" id=""><br>
    <label for="">email</label>
    <input type="text" name="email" id=""><br>
    <label for="">phone</label>
    <input type="text" name="phone" id=""><br>
    <label for="pimage">profile picture</label> <br>
    <input type="file" name="image" id="pimage"><br>
    <label for="">initial password</label>
    <input type="password" name="password" id=""><br>
    <input type="submit" value="updte join" name="upjoin">
   

</form>