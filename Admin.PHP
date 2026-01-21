<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Admin</title>
</head>
<body>
   
<div class="container">
    <h2>Ajouter un plat</h2>

    <form action="" method="POST">
        <input type="text" name="nom_plat" placeholder="Nom du plat" required>

        <input type="number" name="Prix" placeholder="Prix (FCFA)" required>

        <input type="date" name="date_plat" required>

        <button type="submit"name="Envoyer">Ajouter</button>
    </form>
</div>

</body>
</form>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background-color: #f4f6f8;
    color: #333;
}
.container {
    width: 90%;
    max-width: 400px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    
}
form {
    display: flex;
    flex-direction: column;
}

form input, form select {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 15px;
}

form input:focus {
    outline: none;
    border-color: #3498db;
}
button {
    padding: 10px;
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #2980b9;
}


</style> 
        
</html>