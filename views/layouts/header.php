<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset }}/css/styles.css">
  <title>{{ title}}</title>
 
</head>
<body>
<header>
  <h1><a href="{{ base }}/home" >Cours en ligne</a></h1>
  <nav>
    <ul>
      <li><a href="{{ base }}/etudiant">Nos étudiants</a></li>
      <li><a href="{{ base }}/formateur">Nos formateurs</a></li>
      <li><a href="{{ base }}/cours">Nos cours</a></li>
      <li><a href="{{ base }}/inscription">Liste des inscriptions</a></li>
      <li><a href="{{ base }}/galerie">Galerie</a></li> 
      {% if session.privilege_id == 1%}
      <li><a href="{{ base }}/utilisateur/create">Nouvel utilisateur</a></li>
      {% endif%}
        {% if session.privilege_id == 1%}
      <li><a href="{{ base }}/journal">Journal de bord</a></li>
      {% endif%}
      {% if guest %}
      <li><a href="{{ base }}/auth/create">Connexion</a></li>
      {% else %}
      <li><a href="{{ base }}/auth/delete">Déconnexion</a></li>
      {% endif %}
    </ul>
  </nav>
  </header>
<main>
      {%if guest is empty %}
            Salut {{ session.user_name }}
      {% endif %}