# METHODES DE TESTS ET VALIDATION LOGICIELLE

## Les bases de tests

Pour tester de manière exhaustivr et efficace le code, il faut connaitre **tous les cas possible** à tester à partir des exigences et spécifications fonctionnelles et non fonctionnelles

### Les classes ou les partitions d'équivalence

Une classe/partition d'équivalence, c'est l'ensemble de valeurs d'entrées qui donne la même valeur de sortie.

### Les cas limites

Les cas limites sont des cas qui se trouvent entre deux cas d'équivalence consécurives.

### Les cas d'exceptions

Exemples :

1. PHP_INT_MIN - 1 => Exception
2. PHP_INT_MAX + 1 => Exception