# Rapport de TP 3 : Les Formulaires Symfony

## 🎯 Objectif du TP
Ce projet vise à convertir une interface HTML statique en une application Symfony dynamique. L'approche s'appuie sur les composants fondamentaux du framework pour garantir une séparation des responsabilités :
* **Twig** : Pour le rendu et l'affichage des vues.
* **Form Types** : Pour la définition structurée des champs de formulaire.
* **Contrôleur Symfony** : Pour la gestion de la logique métier et du traitement des requêtes.

---

## 🛠 Réalisation Technique

### 1. Intégration de la Vue
Mise en place du design via le framework CSS **Bootstrap 5** pour assurer une mise en page responsive et moderne.
* **Fichier concerné** : `templates/product/show.html.twig`

### 2. Développement du Formulaire (Form Type)
Création d'une classe `ProductType` héritant d' `AbstractType`. Cette approche permet de centraliser la configuration des champs et de faciliter la maintenance.
* **Champs configurés** : Quantité (Integer), Couleur (Choice).
* **Fichier concerné** : `src/Form/Type/ProductType.php`



### 3. Traitement Métier (Contrôleur)
Implémentation de la logique de gestion du cycle de vie du formulaire :
1. **Instanciation** : Utilisation de `createForm()`.
2. **Interception** : Capture des données POST via `handleRequest()`.
3. **Validation** : Vérification de la conformité des données avant traitement.
* **Fichier concerné** : `src/Controller/ProductController.php`



### 4. Personnalisation de l'Affichage
Utilisation des fonctions spécifiques de Twig pour un contrôle granulaire du HTML :
* `form_widget()` et `form_label()` : Pour injecter les classes CSS de Bootstrap.
* `form_start()` et `form_end()` : Pour la gestion automatique des balises et de la protection **CSRF**.

---

## ✅ Résultat Fonctionnel
Le système est pleinement opérationnel. L'utilisateur peut interagir avec les éléments suivants :
* **Quantité** : Sélection numérique validée.
* **Couleur** : Choix via un menu déroulant dynamique.

La soumission du formulaire déclenche le contrôleur, qui récupère et traite les données sous forme d'objet structuré, prêtes à être enregistrées ou ajoutées au panier.


