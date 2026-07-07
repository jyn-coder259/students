<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 w-50"style="font-family:Times New Roman;">
     <h1>Registration Form</h1>
         <form action="form.php" method="post">
         <div class="mb-3">
           <label for="Studentname">Studentname</label>
           <input type="text" class="form-control" id="Studentname" name="Studentname">
         </div>
        <div class="mb-3">
            <label for="Studentid">Studentid</label>
            <input type="text" class="form-control" id="Studentid" name="Studentid">
          </div>
         <div class="mb-3">
            <label for="class">class</label>
            <input type="text" class="form-control" name="class" id="class">
         </div> 
         <div class="mb-3">
          <label for="Gender">gender</label>
          <input type="radio" name="gender"id="female" value="female">female
          <input type="radio" name="gender"id="male" value="male">male
          <input type="radio" name="gender"id="other" value="other">other
         </div>
         <button class="btn btn-primary" name="Register" type="submit">Register</button>
     </form>
    </div>
</body>