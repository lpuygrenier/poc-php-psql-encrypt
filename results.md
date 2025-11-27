Test pour une table avec 3 colonnes: 
- id 
- value (varchar)
- encrypted_value (bytea)

Insertion de 200 000 lignes dans la table

Résultat en temps en fonction des langages, pour la requête :
SELECT id, value, encrypted_value FROM poc ORDER BY encrypted_value DESC;

Postgresql (Database Functions - 23000ms)
Java (Hibernate AttributeConverter - 1300ms)
PHP (Doctrine Custom Type - 1700ms)

Avantage postgres, on garde un contrôle sur les requêtes.

Avantage JAVA/PHP, beaucoup plus rapide, mais le tri sera fait uniquement après avoir chargé l'ensemble du résultat dans une liste/stream.

Analyse à pousser avec plus de lignes/colonnes et autres clés de chiffrement en fonction du contexte.
