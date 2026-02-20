<?php
session_start();

// Inicializar inventario
if (!isset($_SESSION['inventory'])) {
    $_SESSION['inventory'] = [
        'milk' => 0,
        'softdrink' => 0
    ];
}

// Inicializar nombre del trabajador
if (!isset($_SESSION['worker'])) {
    $_SESSION['worker'] = '';
}

$mensaje_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Guardar nombre trabajador
    if (isset($_POST['worker_name'])) {
        $_SESSION['worker'] = $_POST['worker_name'];
    }
    
    //Boton
    if (isset($_POST["add"])) {
        $product = $_POST["product"];
        $quantity = (int)$_POST["quantity"];
        
        if ($product == "milk") {
            $_SESSION['inventory']['milk'] += $quantity;
        } else {
            $_SESSION['inventory']['softdrink'] += $quantity;
        }
    }
    
    // Boton 
    if (isset($_POST["remove"])) {
        $product = $_POST["product"];
        $quantity = (int)$_POST["quantity"];
        
        if ($product == "milk") {
            if ($_SESSION['inventory']['milk'] >= $quantity) {
                $_SESSION['inventory']['milk'] -= $quantity;
            } else {
                $mensaje_error = "Error: No hay suficientes unidades de leche";
            }
        } else {
            if ($_SESSION['inventory']['softdrink'] >= $quantity) {
                $_SESSION['inventory']['softdrink'] -= $quantity;
            } else {
                $mensaje_error = "Error: No hay suficientes unidades de refresco";
            }
        }
    }
    
    //limpia el formulario
    if (isset($_POST["reset"])) {
        $_POST["product"] = "";
        $_POST["quantity"] = "";
    }
}
?>

<h1>Supermarket management</h1>

<form method="post">
    <label>Worker name:</label>
    <input type="text" name="worker_name" value="<?php echo $_SESSION['worker']; ?>">
    <br><br>
    
 <h2>Choose product:</h2>
    <select name="product">
        <option value="milk" <?php echo (isset($_POST['product']) && $_POST['product'] == 'milk') ? 'selected' : ''; ?>>Milk</option>
        <option value="softdrink" <?php echo (isset($_POST['product']) && $_POST['product'] == 'softdrink') ? 'selected' : ''; ?>>Soft Drink</option>
    </select>
    <br><br>
    
 <h2>Product quantity</h2>
    <input type="number" name="quantity" min="1" value="<?php echo isset($_POST['quantity']) ? $_POST['quantity'] : ''; ?>">
    <br><br>
    
    <button type="submit" name="add">add</button>
    <button type="submit" name="remove">remove</button>
    <button type="submit" name="reset">reset</button>
</form>

<?php if ($mensaje_error != ''): ?>
    <p style="color: red;"><?php echo $mensaje_error; ?></p>
<?php endif; ?>

 <h2>Inventory</h2>
<p>worker: <?php echo $_SESSION['worker']; ?></p>
<p>units milk: <?php echo $_SESSION['inventory']['milk']; ?></p>
<p>units soft drink: <?php echo $_SESSION['inventory']['softdrink']; ?></p>