<?php
/*
 
 * Un script PHP commence par <?php et se termine par ?> (vu dans le slide 58).
 * Les commentaires //  et slache etoile  sont vus dans le slide 59.
 */

// Tableau associatif "serveurs" (6 serveurs) :
// cle = nom du serveur, valeur = tableau associatif (cpu %, ram %, status "1"/"0")
// (Tableaux associatifs, vus dans le slide 64)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => '1'),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => '1'),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => '1'),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => '1'),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => '0'),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => '1')
);

// Couleurs (variables de type chaine, slide 60)
$gris   = 'rgb(200,200,200)';
$rouge  = 'rgb(255,180,180)';
$vert   = 'rgb(180,255,180)';
$orange = 'rgb(255,220,150)';

// score = 100 - (cpu + ram) / 2
// (Fonction avec parametres et retour : slide 71 ; operateurs arithmetiques : slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Un serveur est critique si cpu > 85 OU ram > 90
// (Operateurs relationnels et logique || : slide 66)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Etat du serveur : CRITIQUE, OK (score >= 50) ou ATTENTION
// (Conditions if / elseif / else : slide 67)
function calculerEtat($cpu, $ram, $score) {
    if (estCritique($cpu, $ram)) {
        return 'CRITIQUE';
    } elseif ($score >= 50) {
        return 'OK';
    } else {
        return 'ATTENTION';
    }
}

// Variables pour le resume (initialisation de variables : slide 60)
$totalOnline = 0;     // nombre de serveurs online
$sommeScores = 0;     // somme des scores (pour la moyenne)
$meilleurNom = '';    // nom du meilleur serveur
$meilleurScore = -1;  // meilleur score trouve jusqu'ici
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>
    <!-- PHP melange avec du HTML (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>&Eacute;tat</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif : $nom => $infos (vue dans le slide 69)
        foreach ($serveurs as $nom => $infos) {

            // Acces aux cases d'un tableau associatif (slide 64)
            $cpu    = $infos['cpu'];
            $ram    = $infos['ram'];
            $status = $infos['status'];

            // Appel de fonctions (slide 71)
            $score = calculerScore($cpu, $ram);
            $etat  = calculerEtat($cpu, $ram, $score);

            // Texte du status : "1" = online, "0" = offline (condition if / else, slide 67)
            if ($status == '1') {
                $texteStatus = 'online';
                $totalOnline++;          // incrementation (slide 66)
            } else {
                $texteStatus = 'offline';
            }

            // Cumul des scores pour la moyenne (slide 66)
            $sommeScores = $sommeScores + $score;

            // Recherche du meilleur score (condition, slide 67)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }

            // Couleur de fond conditionnelle de la ligne tr (if / elseif / else, slide 67)
            // Priorite : offline (gris) > critique (rouge) > score >= 50 (vert) > sinon orange
            if ($status == '0') {
                $couleur = $gris;
            } elseif (estCritique($cpu, $ram)) {
                $couleur = $rouge;
            } elseif ($score >= 50) {
                $couleur = $vert;
            } else {
                $couleur = $orange;
            }

            // Generation dynamique de la ligne HTML : echo + concatenation avec le point (slides 25, 27 et 60)
            // CSS inline sur le tr
            echo '<tr class="row" style="background-color: ' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $texteStatus . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        // Score moyen sur l'ensemble des serveurs : somme / nombre de serveurs
        // count() est une fonction native sur les tableaux (slide 65)
        $scoreMoyen = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>R&eacute;sum&eacute;</h3>
    <!-- Les valeurs du resume sont affichees avec echo (slide 25), dans des span avec les id demandes -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $scoreMoyen; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . ' (' . $meilleurScore . ')'; ?></span></p>
</body>
</html>