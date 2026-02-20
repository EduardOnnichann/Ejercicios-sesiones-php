<?php
session_start();
?>

<!DOCTYPE html>
<html>
<body>


<h2>Modify array saved in session</h2>

<?php
    $numeros = [10,20,30];
?>

<?php
echo "Position to modify:"
?>
<select>

<?php 
foreach ($numeros as $posicion => $valor){

}

?>

</select>

<form action="welcome.php" method="post">
New value: <input type="text" name="value"><br>

<input type="submit"  value="Modify">
<input type="submit"  value="Average">
<input type="submit"  value="Reset">





</body>
</html>