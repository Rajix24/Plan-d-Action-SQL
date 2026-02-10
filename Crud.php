<?php
include "Database.php";

//Lister tous les titres des livres et leur prix.

/*
$conn = database();
$stmt = $conn->prepare("SELECT titre, prix FROM Livres ");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//Sélectionner les livres dont le prix est supérieur à 20€.

/*
$conn = database();
$stmt = $conn->prepare("SELECT * FROM Livres WHERE prix > 20");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//Afficher les auteurs dont la nationalité est "Française"

/*
$conn = database();
$stmt = $conn->prepare("SELECT * FROM Auteurs WHERE nationalite = 'Francaise'");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/
//Lister les livres triés par date de publication (du plus récent au plus ancien).

/*
$conn = database();
$stmt = $conn->prepare("SELECT * FROM Livres ORDER BY date_publication DESC");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/
//Compter le nombre total de livres dans la table.

/*
$conn = database();
$stmt = $conn->prepare("SELECT count(*) FROM Livres ");
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
echo $data["count(*)"];
*/

//Afficher le titre du livre et le nom de son auteur (INNER JOIN).

/*
$conn = database();
$stmt = $conn->prepare("SELECT Livres.titre, Auteurs.nom FROM Livres JOIN Auteurs");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//Calculer le prix moyen de tous les livres
/*
$conn = database();
$stmt = $conn->prepare("SELECT AVG(prix) AS moy_prix FROM Livres");
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
echo $data["moy_prix"];

*/
//Lister les auteurs et le nombre de livres qu'ils ont écrits 
/*
$conn = database();
$stmt = $conn->prepare("SELECT Auteurs.nom,COUNT(Livres.id) AS NumLivres FROM Livres JOIN Auteurs ON Auteurs.id = Livres.auteur_id GROUP BY Auteurs.nom;");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);

*/
//Trouver tous les livres dont le titre contient le mot "Programmation" 

/*
$conn = database();
$stmt = $conn->prepare("SELECT * FROM Livres WHERE titre LIKE '%DEVLOPPEUR%'");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//Afficher les auteurs qui n'ont aucun livre enregistré (LEFT JOIN et filtre NULL).

/*
$conn = database();
$stmt = $conn->prepare("SELECT nom FROM Auteurs LEFT JOIN Livres ON   Livres.auteur_id  = Auteurs.id WHERE Livres.auteur_id IS NULL");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//SELECT titre,  AVG(prix)  FROM Livres GROUP BY titre LIMIT 1
/*
$conn = database();
$stmt = $conn->prepare("SELECT titre,  AVG(prix)  FROM Livres GROUP BY titre LIMIT 1");
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
show($data);
*/

//Trouver l'auteur qui a le prix total de stock le plus élevé (somme de prix * stock).
/*
$conn = database();
$stmt = $conn->prepare("SELECT Livres.titre, Livres.prix, Auteurs.nom, (Livres.prix * Livres.stock) FROM Livres JOIN Auteurs ON Auteurs.id = Livres.auteur_id group BY titre LIMIT 1;");
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);
show($data);
*/

//Utiliser HAVING pour afficher les auteurs ayant écrit plus de 3 livres.


# SELECT Livres.id,  Auteurs.nom, Livres.titre,Livres.stock, Livres.prix  FROM Livres JOIN Auteurs ON Auteurs.id = Livres.auteur_id  GROUP BY titre HAVING Livres.stock = (SELECT MAX(stock)FROM Livres);
/*
$conn = database();
$stmt = $conn->prepare("SELECT Livres.id,  Auteurs.nom, Livres.titre,Livres.stock, Livres.prix  FROM Livres JOIN Auteurs ON Auteurs.id = Livres.auteur_id  GROUP BY titre HAVING Livres.stock > 3;");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/


    
//Créer une requête qui affiche "Cher" si le prix > 50€ et "Abordable" sinon (CASE WHEN).
/*
$conn = database();
$stmt = $conn->prepare("SELECT titre, prix , CASE WHEN prix > 50 THEN 'expensive' WHEN prix < 50 THEN  'shep' END AS ex FROM Livres;");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
show($data);
*/

//SELECT titre, prix FROM Livres ORDER BY prix DESC LIMIT 3

// $conn = database();
// $stmt = $conn->prepare("SELECT titre, prix FROM Livres ORDER BY prix DESC LIMIT 3");
// $stmt->execute();
// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
// show($data);
function show($var){
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
    die();
}