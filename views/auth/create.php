{{ include('layouts/header.php', {title:'connexion'})}}

<div class="container">
    {% if errors is defined %}
<div>
<ul>
    {% for error in errors %}
        <li>{{ error }}</li>
    {% endfor %}
</ul>
</div>
    {% endif %}

<form method="post">
    <h2>Connexion</h2>
       <label>Courriel utilisateur
        <input type="email" name="email" placeholder="Entrez votre courriel" value="{{utilisateur.email}}">
    </label>
    <label>Mot de passe
        <input type="password" name="motdepasse">
    </label>

    <input type="submit" class="btn" value="connexion">
</form>
</div>

{{ include('layouts/footer.php')}}