# Modules ajoutés pour SGIEP

Ce README explique comment intégrer et utiliser les modules ajoutés (RH, Comptabilité/Banque, CRM, Ventes/Devis) et comment installer la dépendance libre pour l'extraction PDF.

Fichiers ajoutés
- `sgiep_modules.sql` : script SQL pour créer les tables nécessaires.
- `private/class/Salary.php`, `AttendanceDelay.php`, `Contact.php`, `Quote.php`, `QuoteLine.php`, `BankAccount.php`, `BankStatementImporter.php`, `SalesController.php` : modèles et contrôleur minimal.
- `pages/form/new_quote.php` : vue formulaire pour créer un devis.
- `controllers/modules_routes.php` : routes modulaires (à inclure depuis `controllers/Router.php`).
- `vendor/css/style_extra.css` : styles locaux additionnels pour un rendu plus professionnel.

Installation & intégration rapide
1. Importer la base : exécuter `sgiep_modules.sql` dans votre base MySQL/MariaDB.
2. Copier les fichiers ajoutés dans le projet (déjà ajoutés si patch appliqué).
3. Inclure le fichier de routes dans `controllers/Router.php` à l'endroit approprié, par exemple :

```php
// dans controllers/Router.php, après l'initialisation de $db et chargement des controllers
require_once __DIR__ . '/modules_routes.php';
```

4. Inclure la feuille de style dans votre template (par exemple dans `views/template.php` ou header) :
```html
<link rel="stylesheet" href="/vendor/css/style_extra.css">
```

Installation de smalot/pdfparser (optionnel mais recommandé pour PDF → JSON)
1) Assurez-vous d'avoir Composer installé sur Windows (https://getcomposer.org/download/).
2) Ouvrez PowerShell dans le dossier du projet (`c:\Users\Steve\Desktop\SGIEP`).

Exécutez :
```powershell
composer require smalot/pdfparser
```

Fallback sans Composer
- Installer Poppler pour Windows (pdftotext) et ajouter le dossier `bin` au PATH. L'importateur tente `pdftotext` si `smalot/pdfparser` n'est pas disponible.

Utilisation rapide
- Pour créer un devis via interface : accéder à `/?action=new_quote` (ou adaptez selon votre routeur), remplir le formulaire et soumettre.
- Pour importer un relevé bancaire (upload) : créer un formulaire file et poster vers `?action=bank_import`.

- Nouveau : formulaire d'import intégré accessible via `?action=bank_import_form` ou depuis le menu (Comptabilité → Import relevé). Le formulaire poste vers `?action=bank_import` et renvoie un JSON heuristique des opérations extraites.

Limitations et recommandations
- L'extraction PDF est heuristique : les relevés scannés (images) nécessitent OCR (Tesseract) — non inclus.
- Valider toutes les entrées côté serveur avant insertion en base.
- Faire une sauvegarde avant d'importer le SQL en production.

Contact
Si tu veux, j'adapte l'intégration directement dans `controllers/Router.php` et je crée des pages d'administration et de listing pour chaque module.
