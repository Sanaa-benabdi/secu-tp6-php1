<?php
/*
  Un script PHP commence par <?php et se termine par ?> (vu dans le slide 58).
  Les commentaires // et slache etoile sont vus dans le slide 59.
 */

// Tableau associatif "etudiantsNote" : cle = nom de l'etudiant, valeur = moyenne
// (Tableaux associatifs, vus dans le slide 64)
$etudiantsNote = array(
    'JOHN'   => 9,
    'BOB'    => 15.5,
    'RAYANE' => 7,
    'ROSIE'  => 13
);

// Couleurs a utiliser (variables, vues dans le slide 60)
$rouge = 'rgb(251,173,173)';
$vert  = 'rgb(136,248,136)';

// Fonction estAdmissible(note) : retourne vrai si la note est >= 10
// (Fonction avec parametre et retour, vue dans le slide 71)
// (Operateur relationnel >=, vu dans le slide 66)
function estAdmissible($note) {
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Etudiants-Note</title>
</head>
<body>
    <!-- PHP melange avec du HTML (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif : $etudiant => $note (vue dans le slide 69)
        foreach ($etudiantsNote as $etudiant => $note) {

            // Condition if / else (vue dans le slide 67) :
            // on appelle estAdmissible($note) (fonction, slide 71)
            if (estAdmissible($note)) {
                $couleur = $vert;   // admis -> vert
            } else {
                $couleur = $rouge;  // non admis -> rouge
            }

            // Generation dynamique des lignes HTML avec echo et concatenation avec le point (slides 25, 27 et 60)
            // CSS inline : la couleur est appliquee dans l'attribut style
            echo '<tr class="row">';
            echo '<td class="etud">' . $etudiant . '</td>';
            echo '<td class="note" style="background-color: ' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>