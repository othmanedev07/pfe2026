<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Bienvenue dans la page inscription</h1>
    <form action="inscription" method="post">
        @csrf

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error )
                    <li style="color: red;">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <label for="nom">Nom : </label>
        <input type="text" id="nom" name="nom" >
        <br><br>
        <label for="prenom">Prénom : </label>
        <input type="text" id="prenom" name="prenom" >
        <br><br>
        <label for="email"> Email : </label>
        <input type="email" id="email" name="email" >
        <br><br>
        <label for="mdp">Mot de passe : </label>
        <input type="password" id="mdp" name="password" >
        <br><br>
        <label for="confirm_mdp">Confimer Mot de passe : </label>
        <input type="text" id="confirm_mdp" name="password_confirmation" >
        <br><br>
        <label for="telephone">Télephone : </label>
        <input type="text" id="telephone" name="telephone" >
        <br><br>
        <button type="submit">Créer le compte</button>
        <button><a href="{{ route('password.request') }}">Mot de passe oublié</a></button>
        <div>
            <p>Déja un compte : </p>
            <a href="/login"> Se connecter</a>
        </div>
    </form>
</body>

</html>