{{ include('layouts/header.php', { title: 'Liste des étudiants' }) }}

<h2>Liste des étudiants</h2>
<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Niveau</th>
        </tr>
    </thead>
    <tbody>
        {% for etudiant in etudiants %}
        <tr>
            <td>
                <a href="{{ base }}/etudiant/show?id={{ etudiant.id }}">
                    {{ etudiant.nom }}
                </a>
            </td>
            <td>{{ etudiant.email }}</td>
            <td>{{ etudiant.niveau }}</td>
        </tr>
        {% endfor %}
    </tbody>
</table>

<br><br>
 {% if session.privilege_id ==1 %}
<a href="{{ base }}/etudiant/create" class="btn">Nouvel Étudiant</a>
{% endif %}
{{ include('layouts/footer.php') }}
