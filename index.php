<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Voting System</title>

 <!-- Bootstrap css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
    <h1 class="text-info text-center p-3">Voting System</h1>
    <div class="bg-info"> 
        <h2 class="text-center">Login</h2>
        <div class="container">
             <form action="./actions/login.php" method="POST">
                <div class= "mb-3">
                    <input type= "text" class="form-control w-50 m-auto" name= "username" placeholder="Enter your username" required="required">
                </div>
                <div class= "mb-3">
                    <input type= "text" class="form-control w-50 m-auto" name= "mobile" placeholder="Enter your mobile" required="required" maxLength="10" minLength="10">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control w-50 m-auto" name="password" placeholder="Enter your password" required="required">
                </div>
           <div class="mb-3">
            <select name ="std" class = "form-control w-50 m-auto" >
                <option value="group">Group</option>
                <option value="voter">voter</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
<p>Don't have an account? <a href="./partials/registration.php" class="text-white"> Register here</a></p>
</div>
</div>
</from>
</body>
</html>


                
                