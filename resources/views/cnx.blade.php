<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>

<body>

    <form action="{{ route('login') }}" method="post">
    @csrf
        <div>
            <label for="email">Email :</label>
            <br>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error("email")
                {{ $message }}
            @enderror
            <br><br>
            <label for="mdp">Mot de passe :</label>
            <br>
            <input type="password" name="password" id="mdp">
            @error("password")
                {{ $message }}
            @enderror
            <br><br>
            <button type="submit">Se connecter</button>
            <button><a href="#">Mot de passe oublié</a></button>


        </div>
    </form>

</body>

</html>