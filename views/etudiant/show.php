{% include 'layouts/header.php' with { title: 'Afficher l\'étudiant' } %}


  <div class="container">
    <h1>Afficher l'étudiant</h1>

    <p><strong>Nom :</strong> {{ etudiant.nom }}</p>
    <p><strong>Email :</strong> {{ etudiant.email }}</p>
    <p><strong>Niveau :</strong> {{ etudiant.niveau }}</p>
     {% if session.privilege_id ==1 %}
    <a href="{{ base }}/etudiant/edit?id={{ etudiant.id }}" class="btn block">Modifier</a>
      {% endif %}
      {% if session.privilege_id ==1 %}
    <form action="{{ base }}/etudiant/delete" method="post">
      <input type="hidden" name="id" value="{{ etudiant.id }}">
      <input type="submit" value="Supprimer" class="btn red">
    </form>
    {% endif %}
  </div>


{% include 'layouts/footer.php' %}
