<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajouter un niveau</title>
</head>
<body>
    // http://github.com/Marieaucrey/mon-projet
    
   <h2>formulaire d'ajout niveau</h2> 
   <form action="{{route('niveau.store')}}" method="post">
    @csrf
    <label>libelle du niveau</label>
    <input type="text" name="libelle" placeholder="exemple:6eme" required>
    <button type="submit">Enregistrer</button>
    
    </form>
</body>
</html>