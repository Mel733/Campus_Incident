# Campus_Incident

## Cette application web a été créée lors d'un exercice final de mon module PHP.

Votre campus présente des incidents comme des fuites, du matériel informatique défectueux ou autre et vous ne savez pas toujours où les signaler ?

## Campus Incident est là pour vous aider

Ce site web, programmé en PHP, sert de répertoire au signalement de ces incidents :

- Je crée mon compte ou je me connecte
- Je remplis un formulaire avec photo à l'appui
- Le service technique de mon campus reçoit un mail récapitulatif
- Je peux consulter et supprimer mes signalements quand je le souhaite

# Comment lancer le projet

## Conditions :

- Avoir PHP, une base de données avec phpMyAdmin, et Mailpit

## Les étapes, dans l'ordre :

1. Lancer la base de données
2. Dans phpMyAdmin, créer la base `campus`, puis importer le fichier `campus.sql`
3. Créer un fichier `.env` à la racine du projet, avec ces 5 clés :

```
DB_HOST=
DB_PORT=
DB_NAME=
DB_USER=
DB_PASS=
```

4. Créer le dossier `photos` dans `public`
5. Lancer Mailpit :

```powershell
.\mailpit.exe
```

6. Dans un autre terminal, à la racine du projet, lancer le serveur :

```
php -d SMTP=localhost -d smtp_port=1025 -S localhost:8000 -t public
```

7. Ouvrir http://localhost:8000 (les mails arrivent sur http://localhost:8025)

# Et voilà, vous pouvez utiliser Campus Incident