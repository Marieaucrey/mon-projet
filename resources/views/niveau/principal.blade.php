
@extends('main')    
@section('contenu')    

<h2>Liste des niveaux</h2>

    <a href="{{ route('niveau.create') }}">
        Ajouter un niveau
    </a>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID du niveau</th>
                <th>Libellé du niveau</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($niveaux as $niveau)
                <tr>
                    <td>{{ $niveau->id }}</td>

                    <td>{{ $niveau->libelle }}</td>

                    <td>
                        <button>Modifier</button>
                        <button>Supprimer</button>
                    </td>
                </tr>
  @endforeach
        </tbody>




 ma page principale de niveau
 @endsection
    
    
    
    
    
    

