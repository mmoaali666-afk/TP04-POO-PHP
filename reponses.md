### 0.3

Non, $v1 et $v2 ne partagent pas la même valeur de $marque.
Chaque objet possède ses propres propriétés.
La modification de la marque de $v1 n'affecte pas celle de $v2.

## Partie 1 – Questions

### 1.1
Les attributs cin et dateNaissance sont privés.
La méthode getAge() est également privée.
On ne peut pas accéder directement à ces éléments depuis l'extérieur de la classe.

### 1.2
Il serait dangereux de laisser cin en public car toute personne pourrait modifier ou consulter cette information directement.

### 1.3
Non, getAge() n'est pas inutile.
Elle peut être utilisée par une autre méthode de la même classe, par exemple __toString().

### 1.4
Non, le comportement depuis l'extérieur ne change pas.
Un attribut protected reste inaccessible directement depuis l'extérieur de la classe.


## Partie 2 – Questions

### 2.1.a
new Voiture("Noire") utilise la valeur par defaut de vitesse : 0.
new Voiture(120) : PHP peut convertir 120 en chaine de caracteres pour le parametre string, sans strict_types.

### 2.1.b
L'avantage de la promotion de proprietes est de declarer et initialiser les proprietes directement dans le constructeur. Cela reduit le code.

### 2.2.a
PHP ne permet pas de definir deux constructeurs dans une meme classe. Cela provoque une erreur.

### 2.2.b
On peut utiliser un seul constructeur avec des valeurs par defaut pour les parametres.

### 2.2.c
Une methode statique de fabrique permet de creer un objet avec une methode statique, par exemple Personne::depuisTableau($data).

### 2.3.a
Les trois messages sont :
1. Voiture Blanche creee.
2. Voiture Blanche detruite.
3. Fin du script.

### 2.3.b
Sans unset(), le destructeur est appele automatiquement lorsque l'objet est detruit, generalement a la fin du script.

### 2.3.c
Les objets $a et $b sont detruits automatiquement a la fin du script. On observe leur ordre de destruction dans le terminal.

### 2.3.d
On peut ajouter une methode __destruct() dans Personne qui affiche :
echo "Detruire " . __CLASS__;