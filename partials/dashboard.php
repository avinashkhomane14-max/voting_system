<?php
session_start();
$data = $_SESSION['data'];
if($_SESSION['status']==1){
    $status ='<bclass = "text-success">Voted</b>';
}else{
    $status ='<b class = "text-danger">Not Voted</b>';

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting System -Dashboard</title>
 <!-- Bootstrap css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!---css file--->
<link rel ="stylsheet" href ="../style.css">
</head>
<body class="bg-secondary text-light" >
    <div class="container my-5">
        <a href="../" ><bottom class="btn btn-dark text-light px-3">Back to Login</bottom></a>
        <a href="logout.php"><bottom class="btn btn-dark text-light px-3">Logout</bottom></a>
        <h1 class="my-3">Voting System </h1>
        <div class ="row my-5">
            <div class="col-md-7">
            <?php
                if(isset($_SESSION['groups'])){
                    $groups=$_SESSION['groups'];
                    for($i=0; $i<count($groups); $i++){
                        ?>
                        <div class="row">       
                    <div class="col-md-4">
                        <img src =""<?php echo $groups[$i]['photo'] ?>" alt="Group image">
                    </div>
<div class="col-md-8">
    <strong class="text-dark h5">Group name:</strong><br>
    <?php echo $groups[$i]['username'] ?>
    <br>
    <strong class="text-dark h5">Votes:</strong><br>
    <?php echo $groups[$i]['votes'] ?>
</div>
</div>
<form action="../actions/voting.php" method="post">
    <input type="hidden" name="groupvotes" value="<?php echo $groups[$i]['votes'] ?>">
    <input type="hidden" name="groupid" value="<?php echo $groups[$i]['id'] ?>">

<?php
if($_SESSION['status']==1){
    ?>
    <button class="btn_success my-4 text-white px-4">voted</button>
    <?php
}else{
    ?>
    <button class="btn-danger my-3 text-white px-3" type="submit">vote</button>
    <?php
}

?>

</from>
<hr>
<?php      
     }
                }else{
                    ?>
                    <div.class="container">
                    <p>No groups to display</p>
</div>
                    <?php
                } 
                ?>  
                <!--groups-->
                
</div>
<div class="col-md-5">
    <!--user profile-->
    <img src="" alt="User image">
    <br>
    <br>
    <strong class="text-dark h5">name:</strong>
    <?php echo $data['username'];?><br><br>
    <strong class="text-dark h5">mobile:</strong>
    <?php echo $data['mobile'];?><br><br>
    <strong class="text-dark h5">status:</strong>
    <?php echo $status;?><br><br>
</div>
</div>
</body>
</html>