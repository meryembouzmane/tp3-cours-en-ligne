{% include 'layouts/header.php' with { title: 'Modification Étudiant' } %}

<div class="container">
    <form method="post">
        <h2>Modification d'un étudiant</h2>

        <input type="hidden" name="id" value="{{ etudiant.id }}">

        <label>Nom
            <input type="text" name="nom" value="{{ etudiant.nom }}">
        </label>
        {% if errors.nom is defined %}
            <span class="error">{{ errors.nom }}</span>
        {% endif %}

        <label>Email
            <input type="email" name="email" value="{{ etudiant.email }}">
        </label>
        {% if errors.email is defined %}
            <span class="error">{{ errors.email }}</span>
        {% endif %}

        <label>Niveau
            <input type="text" name="niveau" value="{{ etudiant.niveau }}">
        </label>
        {% if errors.niveau is defined %}
            <span class="error">{{ errors.niveau }}</span>
        {% endif %}
            {% if session.privilege_id ==1 %}
        <input type="submit" class="btn" value="Sauvegarder">
        {% endif %}
    </form>
</div>

{% include 'layouts/footer.php' %}
