{% include 'layouts/header.php'  with { title: 'Création d\'un utilisateur' } %}


<div class="container">

    {% if errors is defined %}
    <div class="error">
        <ul>
            {% for error in errors %}
            <li>{{ error }}</li>
            {% endfor %}
        </ul>
    </div>
    {% endif %}

    <form method="post" action="{{ base }}/utilisateur/store">
            <h2>Nouvel utilisateur</h2>

        <label>Nom d'utilisateur
            <input type="text" name="nom_utilisateur" value="{{ utilisateur.nom_utilisateur}}">
        </label>

        <label>Mot de passe
            <input type="password" name="motdepasse">
        </label>

        <label>Adresse courriel
            <input type="email" name="email" value="{{ utilisateur.email}}">
        </label>

        <label>Privilège
            <select name="id_privilege">
                <option value="">Sélectionner</option>
                {% for p in privileges %}
                    <option value="{{ p.id }}"
                        {% if p.id == utilisateur.id_privilege %} selected {% endif %}>
                        {{ p.privilege }}
                    </option>
                {% endfor %}
            </select>
        </label>

        <input type="submit" class="btn" value="Enregistrer">
    </form>
</div>

{% include 'layouts/footer.php' %}
