<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting System - Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">
    <h1 class="text-center text-info p-3">Voting System</h1>
    <div class="bg-info py-4">
        <h2 class="text-center">Register Account</h2>
        <div class="container">

            <form action="actions/register.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <input type="text" class="form-control w-50 m-auto" placeholder="Enter your username" name="username" required="required">
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control w-50 m-auto" placeholder="Enter your mobile" required="required"  name="mobile">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control w-50 m-auto" placeholder="Enter your password" name="password" required="required">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control w-50 m-auto" placeholder="Confirm password" name="cpassword" required="required">
                </div>

                <div class="mb-3">
                    <input type="file" class="form-control w-50 m-auto" name="photo">
                </div>

                <div class="mb-3">
                    <select name="std" class="form-select w-50 m-auto">
                     <option value="group">Group</option>
                     <option value="voter">Voter</option>
                    </select>
                </div>
                <div class="mb-3" Style="text-align: center;">
               <button type="submit" class="btn btn-dark my-4 ">Register</button>
               
               <p>Already have an account? 
               <a href="''/" class="text-white">Login here</a></p>
               </div>
            </form>
        </div>
    </div>

</body>
</html>