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

- Avoir Mailpit
- Lancer Mailpit avec : 
```powershell
.\mailpit.exe
```
- remplissez votre .env
- phpMyAdmin pour importer les tables dans le fichier SQL
- Lancer la base de données

# Ensuite lancer cette ligne de commande :

```
php -d SMTP=localhost -d smtp_port=1025 -S localhost:8000 -t public
```

# Et voilà, vous pouvez utiliser Campus Incident

