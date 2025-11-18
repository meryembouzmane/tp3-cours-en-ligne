{{ include('layouts/header.php', {title: 'Journal de bord'}) }}

<div class="container">
    <h2>Journal de bord</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Nom d'utilisateur</th>
                <th>Adresse IP</th>
                <th>URL visitée</th>
            </tr>
        </thead>
        <tbody>
            {% for ligne in journaux %}
                <tr>
                    <td>{{ ligne.date_visite }}</td>
                    <td>{{ ligne.nom_utilisateur }}</td>
                    <td>{{ ligne.adresse_ip }}</td>
                    <td>{{ ligne.url_visite }}</td>
                </tr>
            {% else %}
                <tr><td colspan="4">Aucun journal enregistré.</td></tr>
            {% endfor %}
        </tbody>
    </table>
</div>

{{ include('layouts/footer.php') }}
