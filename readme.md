TP 3 - Les formulaires en Symfony
Auteur
missaoui abdarrahmane

Objectif du TP
L'objectif de ce TP était de transformer une page HTML statique (fournie au Step 1) en une application dynamique Symfony. Le défi principal consistait à reproduire le design exact (Bootstrap 5) en utilisant le composant Form de Symfony et le moteur de template Twig, sans écrire de HTML "brut" pour les champs du formulaire.

Architecture et Implémentation
1. Création du Form Type (src/Form/ProductType.php)
Au lieu de coder le formulaire en dur dans le contrôleur, j'ai créé une classe dédiée ProductType qui étend AbstractType.

Champs configurés :
quantity : Utilisation de IntegerType avec des contraintes de validation (min: 1, max: 10) et des attributs HTML personnalisés pour le style (max-width: 100px).
color : Utilisation de ChoiceType pour générer la liste déroulante (<select>). Les options (Matte Black, Pearl White, Silver) ont été mappées aux valeurs correspondantes.
Personnalisation : Application des classes Bootstrap (form-control, form-select) directement au niveau des options du widget pour respecter la maquette.
2. Gestion du Contrôleur (src/Controller/ProductController.php)
J'ai mis en place la logique MVC nécessaire pour afficher et traiter le formulaire.

Instanciation : Création du formulaire via $form = $this->createForm(ProductType::class).
Traitement de la requête : Utilisation de handleRequest($request) pour intercepter les données POST.
Validation : Vérification de la validité des données soumises ($form->isSubmitted() && $form->isValid()).
Rendu : Transmission de la vue du formulaire (la variable form) au template Twig.
3. Template et Intégration Twig (templates/product/index.html.twig)
Le template récupère la structure HTML de base et remplace la partie <form> statique par les fonctions Twig de rendu de formulaire.

Fonctions utilisées :
form_start(form): Génère la balise <form> ouvrante.
form_widget(form.quantity): Génère l'input HTML avec les classes et attributs définis dans le Form Type.
form_errors(form.quantity): Affiche les messages de validation si les contraintes ne sont pas respectées.
form_widget(form.save): Génère le bouton submit avec la classe btn-primary.
form_end(form): Ferme le formulaire et gère les champs cachés (CSRF token).
Contraintes et Validation
Le formulaire respecte les règles suivantes :

La quantité doit être un entier entre 1 et 10.
La protection CSRF est activée automatiquement par Symfony.
Le design est 100% responsive via Bootstrap 5.
