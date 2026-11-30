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