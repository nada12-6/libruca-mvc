# LibrUCA MVC PHP

Projet MVP de gestion de bibliotheque en PHP MVC sans framework.

## Installation XAMPP

1. Copier le dossier `libruca-mvc` dans `C:\xampp\htdocs\libruca-mvc`.
2. Demarrer Apache et MySQL dans XAMPP.
3. Importer `database.sql` dans phpMyAdmin ou avec:

```powershell
Get-Content C:\xampp\htdocs\libruca-mvc\database.sql | C:\xampp\mysql\bin\mysql.exe -u root
```

4. Ouvrir:

```text
http://localhost/libruca-mvc/public/
```

Compte admin:

```text
email: admin@libruca.test
password: password
```

Compte etudiant:

```text
email: yassine@example.test
password: password
```

## Fonctionnalites

- Architecture MVC: Router, Controller, Model, Database Singleton.
- Catalogue livres avec recherche et filtre par categorie.
- Detail livre avec auteurs.
- Authentification, inscription, roles admin/etudiant.
- CRUD livres pour admin.
- Emprunts et retours pour utilisateurs connectes.
- Dashboard admin avec statistiques.
- API JSON: `/api/livres` et `/api/livres/{id}`.

