{{ include('layouts/header.php', {title: 'Ajouter une image'}) }}

<div class="container">
  <h2>Ajouter une image à la galerie</h2>

  {% if error is defined %}
    <p>{{ error }}</p>
  {% endif %}

  <form method="post" action="/galerie/store" enctype="multipart/form-data">
    <label for="titre">Titre de l'image :</label>
    <input type="text" name="titre" required>

    <label for="image">Choisir une image :</label>
    <input type="file" name="image" accept="image/*" required>

    <input type="submit" value="Téléverser" class="btn">
  </form>
</div>

{{ include('layouts/footer.php') }}
