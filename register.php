<?php 
include 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == "POST"){
 $username = $_POST['username'];
 $password = $_POST['password'];
 
 $sql = "INSERT INTO User(`nom`,`password`)
            VALUES ('$username', '$password')";

 if(mysqli_query($conn , $sql)){
    echo "New created successfully";
    header("location: index.php");
 }else{
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
 }
 mysqli_close($conn);
  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/register.css">
    <title>digital garden</title>
</head>
<body>
    <form action="register.php" method="post" onsubmit="return validate()">
        <label for="">Nom d’utilisateur:</label>
        <input type="text" name="username">
        <label for="">Mot de passe:</label>
        <input type="password" name="password">
        <label for="">confirmer Mot de passe:</label>
        <input type="password" name="confiremer_password">
        <input type="submit" name="submit" value="register">
    </form>

    <script>
function validate() {
    const username = document.querySelector('input[name="username"]').value.trim();
    const password = document.querySelector('input[name="password"]').value;
    const confirmPassword = document.querySelector('input[name="confiremer_password"]').value;

    if (username === "") {
        alert("Le nom d’utilisateur est obligatoire.");
        return false;
    }
    if (username.length < 3) {
        alert("Le nom d’utilisateur doit contenir au moins 3 caractères.");
        return false;
    }
    if (password === "") {
        alert("Le mot de passe est obligatoire.");
        return false;
    }
    if (password.length < 6) {
        alert("Le mot de passe doit contenir au moins 6 caractères.");
        return false;
    }
    if (password !== confirmPassword) {
        alert("Les mots de passe ne correspondent pas.");
        return false;
    }
    return true;
}
</script>

</body>
</html>