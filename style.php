<?php header("Content-type: text/css"); ?>

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f7f6;
    display: flex;
    justify-content: center;
    padding: 20px;
}

.container {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 900px; /* Légèrement plus large pour l'espace */
}

h1 { color: #333; text-align: center; margin-bottom: 25px; }

.add-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
}

input, textarea, select, button {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

button {
    background-color: #28a745;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s;
}

button:hover { background-color: #218838; }

/* --- SECTION TABLEAU --- */

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    table-layout: fixed; /* Force le respect des largeurs de colonnes */
}

/* Largeurs fixes pour éviter les décalages */
th:nth-child(1) { width: 20%; } /* Tâche */
th:nth-child(2) { width: 40%; } /* Description */
th:nth-child(3) { width: 15%; } /* Statut */
th:nth-child(4) { width: 25%; } /* Actions */

th, td {
    padding: 18px 10px; /* Plus d'espace vertical entre les lignes */
    border-bottom: 1px solid #eee;
    text-align: left;
    vertical-align: middle;
}

th {
    color: #777;
    text-transform: uppercase;
    font-size: 0.85em;
    letter-spacing: 1px;
}

/* Alignement centré pour le statut et son titre */
th:nth-child(3), td:nth-child(3) {
    text-align: center;
}

/* --- BADGES ET BOUTONS --- */

.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75em;
    font-weight: bold;
    display: inline-block;
    min-width: 85px; /* Tous les badges auront la même largeur */
    text-align: center;
}

.en-cours { background: #fff3cd; color: #856404; }
.terminé { background: #d4edda; color: #155724; }
.en-attente { background: #e2e3e5; color: #383d41; }

/* Conteneur des actions pour espacer Modifier et Supprimer */
td:last-child {
    display: flex;
    gap: 10px;
    justify-content: flex-start;
}

.btn-edit, .btn-delete {
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 0.8em;
    font-weight: 500;
    border: none;
    cursor: pointer;
    display: inline-block;
    text-align: center;
    flex: 1; /* Permet aux boutons d'avoir la même taille */
}

.btn-edit {
    background-color: #ffc107;
    color: #212529;
}

.btn-edit:hover { background-color: #e0a800; }

.btn-delete {
    background-color: #dc3545;
    color: white;
}

.btn-delete:hover { background-color: #c82333; }