# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** |ETU001931 |
| **Système** (Windows, macOS, Linux et version) |Windows10– 64 bits (x64) |
| **Méthode d'installation** | Téléchargement PHP.** Sur `https://windows.php.net/download/` |
| **Durée de l'installation** |30mn |

## Résultats des tests

**Test 1, `php -v` :**

PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
Copyright © The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright © Zend by Perforce

**Test 2, extensions :**

mbstring
pdo_sqlite
sqlite3

**Test 3, `php test.php` :**

PHP 8.6.1 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) :oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|'Select-String' n’est pas reconnu en tant que commande interne
ou externe, un programme exécutable ou un fichier de commandes.|Utilisation d'une commande PowerShell dans CMD|Ouverture de PowerShell et exécution de la commande php -m \| Select-String -Pattern "pdo_sqlite\|sqlite3\|mbstring"|
| | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
```
