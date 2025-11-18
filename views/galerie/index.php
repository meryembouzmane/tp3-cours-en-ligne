{{ include('layouts/header.php', {title: 'Galerie'}) }}

<div class="container">
    <h2>Galerie d'images</h2>

    <div class="galerie">
        {% for image in images %}
            <div class="carte-image">
                <img src="{{ base }}/public/uploads/{{ image.fichier }}" alt="{{ image.titre }}" width="200">
                <p>{{ image.titre }}</p>
                <small>{{ image.date_creation|date("d/m/Y H:i") }}</small>
            </div>
        {% else %}
            <p>Aucune image enregistrée pour le moment.</p>
        {% endfor %}
    </div>
</div>

{{ include('layouts/footer.php') }}
