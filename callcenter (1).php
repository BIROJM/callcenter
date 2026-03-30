<?php

// Démarrer la session pour pouvoir utiliser les variables de session
session_start();

// Vérifier si le paramètre 'PHONE_NUMBER' est passé dans l'URL
if (isset($_GET['PHONE_NUMBER'])) {

    $number = $_GET['PHONE_NUMBER'];

    // var_dump("http://192.168.4.139:5500/api/v1/getUserDataByNumber/$number"); exit();
    // URL de l'API pour récupérer les données de l'utilisateur
    $apiUrl = "http://192.168.4.139:5500/api/v1/getUserDataByNumber/$number";
    // Initialiser l'URL pour envoyer la requête GET
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Décoder la réponse JSON de l'API
    $userData = json_decode($response, true);
    // var_dump($userData); exit();
    // Vérifier si les données sont récupérées correctement
    if ($userData['statusCode'] === 200 && !empty($userData['data'])) {
        // $user = $userData['data']; // L'utilisateur récupéré

        $user = $userData['data']['donnees'];  // Récupérer les données utilisateur
        $commentaires = $userData['data']['commentaires'];  // Récupérer les commentaires

    } else {
        $error = "Aucune donnée trouvée pour le numéro: $number";
    }

} else {
    $error = "Aucun numéro passé dans l'URL.";
}

// Traitement du formulaire lorsque le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    //var_dump($_POST);exit;
    $data = [
        "id_acteurs" => $_POST['id_acteurs'],
        "numero" => $_POST['numero'],
        "types_acteurs" => $_POST['types_acteurs'],
        "typeclients" => $_POST['typeclients'],
        "nom" => $_POST['nom'],
        "id" => $_POST['id'],
        "prenom" => $_POST['prenom'],
        "speculationprincipale" => $_POST['speculationprincipale'],
        "sexe" => $_POST['sexe'],
        "district" => $_POST['district'],
        "region" => $_POST['region'],
        "department" => $_POST['department'],
        "subprefecture" => $_POST['subprefecture'],
        "locality" => $_POST['locality'],
        "raison" => $_POST['raison'],
        "addby_name" => $_POST['addby_name'],
        "add_by" => $_POST['add_by'],
        "commentaire" => $_POST['commentaire'],
        "autres" => $_POST['autres']


    ];

    // print_r($_POST['addby_name']);exit;

    // URL de l'API pour envoyer les données
    $submitUrl = "http://192.168.4.139:5500/api/v1/callcenter-records";
    // Initialiser cURL pour envoyer la requête POST
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $submitUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: application/json']);

    // Exécuter la requête et récupérer la réponse
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Décoder la réponse
    $responseData = json_decode($response, true);

    if ($httpCode == 200 && isset($responseData['statusCode']) && $responseData['statusCode'] == 200) {
        $responseMessage = $responseData['statusMessage'];
    } else {
        $responseMessage = "Erreur lors de l'envoi des données.";
    }


    // Condition de succès
    if ($httpCode == 200 && isset($responseData['statusCode']) && $responseData['statusCode'] == 200) {
        $responseMessage = $responseData['statusMessage'];
        $messageColor = 'text-green-600'; // Exemple de couleur pour un message de succès
    } else {
        // Si la réponse n'est pas réussie
        $responseMessage = "Erreur lors de l'envoi des données.";
        $messageColor = 'text-red-600'; // Exemple de couleur pour un message d'erreur
    }

    // Affichage de l'alerte
    echo '<div class="fixed inset-0 flex items-center justify-center z-50 bg-gray-600 bg-opacity-50">
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full text-center">
                <p class="' . htmlspecialchars($messageColor) . '">' . htmlspecialchars($responseMessage) . '</p>
                <button onclick="closeModalAndReload()" class="mt-4 py-2 px-4 bg-gray-700 text-white rounded hover:bg-gray-600">Fermer</button>
            </div>
        </div>';

    // Vérifier le code de réponse
    if ($httpCode == 200 && isset($responseData['statusCode']) && $responseData['statusCode'] == 200) {
        $responseMessage = $responseData['statusMessage'];
        // Stocker le message dans la session pour l'afficher après la redirection
        $_SESSION['responseMessage'] = $responseMessage;
    } else {
        $responseMessage = "Erreur lors de l'envoi des données.";
        // Stocker le message d'erreur dans la session
        $_SESSION['responseMessage'] = $responseMessage;
    }

    // Attendre quelques secondes avant de rediriger (exemple: 3 secondes)
    sleep(3); // Attendre 3 secondes
    // Redirection pour éviter une nouvelle soumission lors du rechargement
    header("Location: " . $_SERVER['REQUEST_URI']); // Redirige vers la même page
    // die($responseMessage = "Données envoyées avec succès");

}

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EAgri - Formulaire de Soumission</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#28a745]  p-4 flex justify-center">

    <?php if (isset($error)): ?>
        <p style="color: white;"><?= $error; ?></p>
    <?php endif; ?>

    <?php if (isset($errorMessage)): ?>
        <p style="color: red;"><?= $errorMessage; ?></p>
    <?php endif; ?>



    <?php if (isset($responseMessage)):

        // Vérifier si le code de réponse HTTP est 200 pour définir la couleur
        $messageColor = ($httpCode == 200 && isset($responseData['statusCode']) && $responseData['statusCode'] == 200) ? 'text-green-500' : 'text-red-500'; ?>
        <!-- Conteneur de l'alerte -->
        <div class="fixed inset-0 flex items-center justify-center z-50 bg-gray-600 bg-opacity-50">
            <!-- Alerte -->
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full text-center">
                <p class="<?= $messageColor; ?>"><?= htmlspecialchars($responseMessage); ?></p>
                <!-- Bouton de fermeture -->
                <button onclick="closeModalAndReload()"
                    class="mt-4 py-2 px-4 bg-gray-700 text-white rounded hover:bg-gray-600">Fermer</button>
                <!-- <button onclick="location.reload();" class="mt-4 py-2 px-4 bg-gray-700 text-white rounded hover:bg-gray-600">Fermer</button> -->
            </div>
        </div>

    <?php endif; ?>

    <!-- Vérification pour afficher l'alerte si un message est stocké dans la session -->
    <?php if (isset($_SESSION['responseMessage'])):
        // Déterminer la couleur du message selon le statut de la réponse
        $messageColor = ($httpCode == 200 && isset($responseData['statusCode']) && $responseData['statusCode'] == 200) ? 'text-green-500' : 'text-red-500'; ?>
        <!-- Conteneur de l'alerte -->
        <div class="fixed inset-0 flex items-center justify-center z-50 bg-gray-600 bg-opacity-50">
            <!-- Alerte -->
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full text-center">
                <p class="<?= $messageColor; ?>"><?= htmlspecialchars($_SESSION['responseMessage']); ?></p>
                <!-- Bouton de fermeture -->
                <button onclick="closeModalAndReload()"
                    class="mt-4 py-2 px-4 bg-gray-700 text-white rounded hover:bg-gray-600">Fermer</button>
            </div>
        </div>
        <?php
        // Réinitialiser le message de la session après l'affichage
        unset($_SESSION['responseMessage']);
    endif;
    ?>

    <div class="w-full max-w-<?= count($user) == 1 ? '6xl' : '6xl' ?>" size-full md:size-auto">

        <div class="grid grid-cols-<?= count($user) == 1 ? '1' : '2' ?> gap-2"></div>

        <!-- deuxieme partie -->
        <?php if (isset($user)): ?>

            <!-- Récupérer typeclients depuis le premier élément du tableau $user -->
            <?php $typeclients = isset($user[0]['typeclients']) ? $user[0]['typeclients'] : ''; ?>

            <!-- Condition basée sur la valeur de $typeclients -->
            <?php if ($typeclients == "Membre"): ?>

                <div class="bloc-membre">

                    <?php foreach ($user as $items): ?>

                        <div class="grid grid-cols-2 gap-3">
                            <!-- Formulaire E-Agri (à gauche) -->

                            <form id="<?= $items['id']; ?>" action="" method="POST"
                                class="grid grid-cols-2 gap-5 bg-white p-10 rounded-md mb-6">
                                <input type="hidden" name="id_acteurs" value="1">

                                <div class="col-span-2 text-center">
                                    <h2 class="text-xl font-extrabold text-[#28a745] mb-6 text-center tracking-wide drop-shadow-lg">
                                        FORMULAIRE E-Agri </h2>
                                </div>

                                <div class="col-span-2 text-center">
                                    <h1 class="hidden text-base">Type d'acteur : <strong>
                                            <?= $items['activitprincipale']; ?></strong>
                                    </h1>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="types_acteurs">Type acteur:</label>
                                    <input type="text" id="types_acteurs" name="types_acteurs"
                                        value="<?= $items['activitprincipale']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="addby_name">Agent call center :</label>
                                    <select id="addby_name" name="addby_name"
                                        class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                        <?php
                                        // Exemple de tableau des agents
                                        $agents = ['AKISSI GISELE', 'SEHI LOU'];  // Tu peux ajouter d'autres agents ici
                            
                                        // Variable pour savoir si un agent est trouvé dans les commentaires
                                        $selectedAgent = null;

                                        // Parcours des commentaires pour trouver un agent correspondant
                                        foreach ($commentaires as $commentaire) {
                                            // On cherche dans les commentaires si un des agents est dans 'typeclients'
                                            foreach ($agents as $agent) {
                                                if (strpos($commentaire['addby_name'], $agent) !== true) {
                                                    // Si l'agent est trouvé, on enregistre le premier agent trouvé et on arrête la recherche
                                                    $selectedAgent = $agent;
                                                    break 2;  // On quitte les deux boucles dès qu'on trouve un agent
                                                }
                                            }
                                        }

                                        // On parcourt à nouveau les agents pour afficher les options
                                        foreach ($agents as $agent) {
                                            // Vérifie si cet agent doit être sélectionné
                                            $selected = ($selectedAgent == $agent) ? 'selected' : '';
                                            echo "<option value=\"$agent\" $selected>$agent</option>";
                                        }
                                        ?>
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label class="text-black" for="datedenaissance">Date de Soumission:</label>
                                    <input type="date" name="datedesoumission" id="datedesoumission"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                </div>
                                <script>
                                    // Fonction pour formater la date au format YYYY-MM-DD
                                    function getCurrentDate() {
                                        const today = new Date();
                                        const year = today.getFullYear();
                                        const month = String(today.getMonth() + 1).padStart(2, '0'); // Les mois commencent à 0
                                        const day = String(today.getDate()).padStart(2, '0');
                                        return `${year}-${month}-${day}`;
                                    }
                                    // Récupérer l'élément input et lui attribuer la date du jour
                                    document.getElementById('datedesoumission').value = getCurrentDate();
                                </script>

                                <div class="form-group ">
                                    <label class="text-black" for="typeclients">Type de client:</label>
                                    <input type="text" id="typeclients" name="typeclients" value="<?= $items['typeclients']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>


                                <div class="form-group">
                                    <label class="text-black" for="numero">Numéro:</label>
                                    <input type="number" id="numero" name="numero" value="<?= $items['numero']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        >
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="nom">Nom:</label>
                                    <input type="text" id="nom" name="nom" value="<?= $items['nom']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="id">Identifiant:</label>
                                    <input type="text" name="id" value="<?= $items['id']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="prenom">Prénoms:</label>
                                    <input type="text" name="prenom" value="<?= $items['prenom']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>


                                <div class="form-group">
                                    <label class="text-black" for="sexe">Sexe:</label>
                                    <input type="text" name="sexe" value="<?= $items['sexe']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="speculationprincipale">Spéculation principale:</label>
                                    <input type="text" name="speculationprincipale" value="<?= $items['speculationprincipale']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class=" form-group">
                                    <label class="text-black" for="district">District:</label>
                                    <input type="text" name="district" value="<?= $items['district']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label class="text-black" for="region">Région:</label>
                                    <input type="text" name="region" value="<?= $items['region']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class=" form-group">
                                    <label class="text-black" for="department">Département:</label>
                                    <input type="text" name="department" value="<?= $items['department']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class=" form-group">
                                    <label class="text-black" for="subprefecture">Sous Prefecture:</label>
                                    <input type="text" name="subprefecture" value="<?= $items['subprefecture']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class=" col-span-2 form-group">
                                    <label class="text-black" for="locality">Localité:</label>
                                    <input type="text" name="locality" value="<?= $items['locality']; ?>"
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                        readonly>
                                </div>

                                <div class="col-span-2 form-group">
                                    <label class="text-black" for="raison">Motif:</label>
                                    <select id="raison" name="raison"
                                        class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                        <option value="">Sélectionnez le motif</option> <!-- Option vide -->
                                        <option value="Demande d'information">Demande d'information</option>
                                        <option value="Demande d'enrolement">Demande d'enrolement</option>
                                        <option value="Demande de financement">Demande de financement</option>
                                        <option value="Demande de prêt ">Demande de prêt</option>
                                        <option value="Modification de publication">Modification de publication</option>
                                        <option value="Modification d'offre">Modification d'offre</option>
                                        <option value="Verification des publications">Verification des publications</option>
                                        <option value="Problème technique">Problème technique</option>
                                        <option value="Problème lié à l'application">Problème lié à l'application</option>
                                        <option value="Vérification d'activités">Vérification d'activité</option>
                                        <option value="Conseils ">Conseils</option>
                                        <option value="Autres problèmes">Autres problèmes</option>
                                    </select>
                                </div>

                                <div class="col-span-2 form-group">
                                    <label class="text-black" for="commentaire">Commentaire:</label>
                                    <textarea id="commentaire" name="commentaire" rows="4"
                                        placeholder="Écrivez votre commentaire ici..."
                                        class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"></textarea>
                                </div>

                                <!-- <input type="hidden" name="addby_name" value=""> -->
                                <input type="hidden" name="add_by" value="">

                                <div class="flex justify-center col-span-2">
                                    <button
                                        class="rounded-md bg-[#28a745] w-full px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#28a745]"
                                        type="submit">Enregistrer</button>
                                </div>

                            </form>

                            <!-- Section Commentaires et Motifs (à droite) -->
                            <div class="w-full max-w-lg bg-gradient-to-r p-8 rounded-2xl  transform transition-all">

                                <h2 class="text-xl font-extrabold text-white mb-6 tracking-wide ">
                                    Motifs & Commentaires précédents
                                </h2>

                                <!-- Mon tableau -->
                                <table class="min-w-full table-auto border-collapse border border-gray-300">
                                    <thead>
                                        <tr>
                                            <th
                                                class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                Motif</th>
                                            <th
                                                class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                Commentaire
                                            </th>
                                            <th
                                                class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                Date et Heure
                                            </th>
                                            <th
                                                class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                Agent
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                        <?php foreach ($commentaires as $commentaire): ?>
                                            <tr class="bg-white border-b">
                                                <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                    <?= htmlspecialchars($commentaire['raison']) ?>
                                                </td>
                                                <td class="px-2 py-2 text-gray-800 text-sm comment-preview whitespace-nowrap"
                                                    data-comment="<?= htmlspecialchars($commentaire['commentaire']) ?>">
                                                    <?= htmlspecialchars(substr($commentaire['commentaire'], 0, 10)) ?> ... Voire plus
                                                </td>
                                                <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                    <?= htmlspecialchars($commentaire['datecreation']) ?>
                                                </td>
                                                <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                    <?= htmlspecialchars($commentaire['addby_name']) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <!--  fin -->
                            </div>
                        <?php endforeach; ?>


                    </div>

                <?php elseif ($typeclients == "Prospect"): ?>

                    <div class="bloc-users">

                        <?php foreach ($user as $items): ?>

                            <div class="grid grid-cols-2 gap-3">

                                <form id="<?= $items['id']; ?>" action="" method="POST"
                                    class="grid grid-cols-2 gap-5 bg-white p-10 rounded-md mb-6">
                                    <input type="hidden" name="id_acteurs" value="1">

                                    <div class="col-span-2 text-center">
                                        <h2
                                            class="text-xl font-extrabold text-[#28a745] mb-6 text-center tracking-wide drop-shadow-lg">
                                            FORMULAIRE E-Agri PROSPECT</h2>
                                    </div>

                                    <div class="col-span-2 text-center">
                                        <h1 class="hidden text-base">Type d'acteur : <strong>
                                                <?= $items['activitprincipale']; ?></strong>
                                        </h1>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="types_acteurs">Type acteur:</label>
                                        <select id="types_acteurs" name="types_acteurs"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                            <option value="">Sélectionnez un type d'acteur</option> <!-- Option vide -->
                                            <option value="Producteur(trice)">Producteur(trice)</option>
                                            <option value="Producteur(trice)/Transformateur(trice)">Producteur(trice)/Transformateur(trice)</option>
                                            <option value="Producteur(trice) Cultures maraîchères">Producteur(trice) Cultures maraîchères</option>
                                            <option value="Producteur(trice) Manioc">Producteur(trice) Manioc</option>
                                            <option value="Producteur(trice) Maïs">Producteur(trice) Maïs</option>
                                            <option value="Producteur(trice) Riz">Producteur(trice) Riz</option>
                                            <option value="Pisciculteur">Pisciculteur</option>
                                            <option value="Aquaculteur">Aquaculteur</option>
                                            <option value="Alévineur">Alévineur</option>
                                            <option value="Raniculture">Raniculteur</option>
                                            <option value="Rizipisciculture">Rizipisciculteur</option>
                                            <option value="Transformateur(trice)">Transformateur(trice)</option>
                                            <option value="Acheteurs de produit">Acheteurs de produit</option>
                                            <option value="Aménagistes d'étang">Aménagistes d'étang</option>
                                            <option value="Transporteur">Transporteur</option>
                                            <option value="Mareyeuse">Mareyeuse</option>
                                            <option value="Fournisseurs d'intrant">Fournisseurs d'intrant</option>
                                            <option value="Restaurateur(trice)">Restaurateur(trice)</option>
                                            <option value="Autres">Autres</option>                                            
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label class="text-black" for="addby_name">Agent call center :</label>
                                        <select id="addby_name" name="addby_name"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                            <?php
                                            // Exemple de tableau des agents
                                            $agents = ['AKISSI GISELE', 'SEHI LOU'];  // Tu peux ajouter d'autres agents ici
                                
                                            // Variable pour savoir si un agent est trouvé dans les commentaires
                                            $selectedAgent = null;

                                            // Parcours des commentaires pour trouver un agent correspondant
                                            foreach ($commentaires as $commentaire) {
                                                // On cherche dans les commentaires si un des agents est dans 'typeclients'
                                                foreach ($agents as $agent) {
                                                    if (strpos($commentaire['addby_name'], $agent) !== true) {
                                                        // Si l'agent est trouvé, on enregistre le premier agent trouvé et on arrête la recherche
                                                        $selectedAgent = $agent;
                                                        break 2;  // On quitte les deux boucles dès qu'on trouve un agent
                                                    }
                                                }
                                            }

                                            // On parcourt à nouveau les agents pour afficher les options
                                            foreach ($agents as $agent) {
                                                // Vérifie si cet agent doit être sélectionné
                                                $selected = ($selectedAgent == $agent) ? 'selected' : '';
                                                echo "<option value=\"$agent\" $selected>$agent</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="datedenaissance">Date de Soumission:</label>
                                        <input type="date" name="datedesoumission" id="datedesoumission"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <script>
                                        // Fonction pour formater la date au format YYYY-MM-DD
                                        function getCurrentDate() {
                                            const today = new Date();
                                            const year = today.getFullYear();
                                            const month = String(today.getMonth() + 1).padStart(2, '0'); // Les mois commencent à 0
                                            const day = String(today.getDate()).padStart(2, '0');
                                            return `${year}-${month}-${day}`;
                                        }

                                        // Récupérer l'élément input et lui attribuer la date du jour
                                        document.getElementById('datedesoumission').value = getCurrentDate();
                                    </script>

                                    <div class="form-group ">
                                        <label class="text-black" for="typeclients">Type de client:</label>
                                        <input type="text" id="typeclients" name="typeclients" value="<?= $items['typeclients']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>


                                    <div class="form-group">
                                        <label class="text-black" for="numero">Numéro:</label>
                                        <input type="number" id="numero" name="numero" value="<?= $items['numero']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            >
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="nom">Nom:</label>
                                        <input type="text" id="nom" name="nom" value="<?= $items['nom']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="id">Identifiant:</label>
                                        <input type="text" name="id" value="<?= $items['id']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="prenom">Prénoms:</label>
                                        <input type="text" name="prenom" value="<?= $items['prenom']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="sexe">Sexe:</label>
                                        <input type="text" name="sexe" value="<?= $items['sexe']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="speculationprincipale">Spéculation principale:</label>
                                        <input type="text" name="speculationprincipale"
                                            value="<?= $items['speculationprincipale']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="district">District:</label>
                                        <input type="text" name="district" value="<?= $items['district']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="region">Région:</label>
                                        <input type="text" name="region" value="<?= $items['region']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="department">Département:</label>
                                        <input type="text" name="department" value="<?= $items['department']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="subprefecture">Sous Prefecture:</label>
                                        <input type="text" name="subprefecture" value="<?= $items['subprefecture']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="locality">Localité:</label>
                                        <input type="text" name="locality" value="<?= $items['locality']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>

                                    <div class="col-span-2 form-group">
                                        <label class="text-black" for="raison">Motif:</label>
                                        <select id="raison" name="raison"
                                        class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                        <option value="">Sélectionnez le motif</option> <!-- Option vide -->
                                        <option value="Demande d'information">Demande d'information</option>
                                        <option value="Demande d'enrolement">Demande d'enrolement</option>
                                        <option value="Demande de financement">Demande de financement</option>
                                        <option value="Demande de prêt ">Demande de prêt</option>
                                        <option value="Modification de publication">Modification de publication</option>
                                        <option value="Modification d'offre">Modification d'offre</option>
                                        <option value="Verification des publications">Verification des publications</option>
                                        <option value="Problème technique">Problème technique</option>
                                        <option value="Problème lié à l'application">Problème lié à l'application</option>
                                        <option value="Vérification d'activités">Vérification d'activité</option>
                                        <option value="Conseils ">Conseils</option>
                                        <option value="Autres problèmes">Autres problèmes</option>
                                    </select>
                                    </div>

                                    <div class="col-span-2 form-group">
                                        <label class="text-black" for="commentaire">Commentaire:</label>
                                        <textarea id="commentaire" name="commentaire" rows="4"
                                            placeholder="Écrivez votre commentaire ici..."
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"></textarea>
                                    </div>

                                    <!-- <input type="hidden" name="addby_name" value=""> -->
                                    <input type="hidden" name="add_by" value="">

                                    <div class="flex justify-center col-span-2">
                                        <button
                                            class="rounded-md bg-[#28a745] w-full px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#28a745]"
                                            type="submit">Enregistrer</button>
                                    </div>

                                </form>


                                <div
                                    class="w-full max-w-lg [#28a745] from-[#28a745] to-[#34d399] p-8 rounded-2xl  transform transition-all">

                                    <h2 class="text-xl font-extrabold text-white mb-6 tracking-wide drop-shadow-lg">
                                        Motifs & Commentaires précédents
                                    </h2>


                                    <!-- Mon tableau -->
                                    <table class="min-w-full table-auto border-collapse border border-gray-300">

                                        <thead>
                                            <tr>
                                                <th
                                                    class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                    Motif</th>
                                                <th
                                                    class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                    Commentaire
                                                </th>
                                                <th
                                                    class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                    Date et Heur
                                                </th>
                                                <th
                                                    class="px-2 py-2 bg-gray-200 text-left font-medium text-gray-700 text-sm whitespace-nowrap">
                                                    Agent
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php foreach ($commentaires as $commentaire): ?>
                                                <tr class="bg-white border-b">
                                                    <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                        <?= htmlspecialchars($commentaire['raison']) ?>
                                                    </td>
                                                    <td class="px-2 py-2 text-gray-800 text-sm comment-preview whitespace-nowrap"
                                                        data-comment="<?= htmlspecialchars($commentaire['commentaire']) ?>">
                                                        <?= htmlspecialchars(substr($commentaire['commentaire'], 0, 10)) ?> ... Voire
                                                        plus
                                                    </td>
                                                    <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                        <?= htmlspecialchars($commentaire['datecreation']) ?>
                                                    </td>
                                                    <td class="px-2 py-2 text-gray-800 text-sm whitespace-nowrap">
                                                        <?= htmlspecialchars($commentaire['addby_name']) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>

                                        </tbody>
                                    </table>
                                    <!--  fin -->

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="bloc-default">

                                <form id="<?= $items['id']; ?>" action="" method="POST"
                                    class="grid grid-cols-2 gap-5 bg-white p-10 rounded-md">
                                    <input type="hidden" name="id_acteurs" value="1">
                                    <!-- <input type="hidden" name="types_acteurs" value=""> -->
                                    <div class="col-span-2 text-center">
                                        <h2
                                            class="text-3xl font-extrabold text-[#28a745] mb-6 text-center tracking-wide drop-shadow-lg">
                                            E-Agri</h2>
                                    </div>


                                    <div class="form-group">
                                        <label class="text-black" for="addby_name">Agent call center :</label>
                                        <select id="addby_name" name="addby_name"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                            <option value="SEHI LOU">SEHI LOU</option>
                                            <option value="AKISSI GISELE">AKISSI GISELE</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="types_acteurs">Type acteur:</label>
                                        <select id="types_acteurs" name="types_acteurs"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                            <option value="">Sélectionnez un type d'acteur</option> <!-- Option vide -->
                                            <option value="Producteur(trice)">Producteur(trice)</option>
                                            <option value="Producteur(trice)/Transformateur(trice)">Producteur(trice)/Transformateur(trice)</option>
                                            <option value="Producteur(trice) Cultures maraîchères">Producteur(trice) Cultures maraîchères</option>
                                            <option value="Producteur(trice) Manioc">Producteur(trice) Manioc</option>
                                            <option value="Producteur(trice) Maïs">Producteur(trice) Maïs</option>
                                            <option value="Producteur(trice) Riz">Producteur(trice) Riz</option>
                                            <option value="Pisciculteur">Pisciculteur</option>
                                            <option value="Aquaculteur">Aquaculteur</option>
                                            <option value="Alévineur">Alévineur</option>
                                            <option value="Raniculture">Raniculteur</option>
                                            <option value="Rizipisciculture">Rizipisciculteur</option>
                                            <option value="Transformateur(trice)">Transformateur(trice)</option>
                                            <option value="Acheteurs de produit">Acheteurs de produit</option>
                                            <option value="Aménagistes d'étang">Aménagistes d'étang</option>
                                            <option value="Transporteur">Transporteur</option>
                                            <option value="Mareyeuse">Mareyeuse</option>
                                            <option value="Fournisseurs d'intrant">Fournisseurs d'intrant</option>
                                            <option value="Restaurateur(trice)">Restaurateur(trice)</option>
                                            <option value="Autres">Autres</option>                                           
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label class="text-black" for="datedenaissance">Date de Soumission:</label>
                                        <input type="date" name="datedesoumission" id="datedesoumission"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>


                                    <script>
                                        // Fonction pour formater la date au format YYYY-MM-DD
                                        function getCurrentDate() {
                                            const today = new Date();
                                            const year = today.getFullYear();
                                            const month = String(today.getMonth() + 1).padStart(2, '0'); // Les mois commencent à 0
                                            const day = String(today.getDate()).padStart(2, '0');
                                            return `${year}-${month}-${day}`;
                                        }

                                        // Récupérer l'élément input et lui attribuer la date du jour
                                        document.getElementById('datedesoumission').value = getCurrentDate();
                                    </script>

                                    <div class="form-group">
                                        <label class="text-black" for="typeclients">Type client:</label>
                                        <select id="typeclients" name="typeclients"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            required>
                                            <option value="Prospect">Prospect</option>
                                            <option value="Membre">Membre</option>

                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="numero">Numéro:</label>
                                        <input type="number" id="numero" name="numero" value="<?= $_GET['PHONE_NUMBER']; ?>"
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            >
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="nom">Nom:</label>
                                        <input type="text" id="nom" name="nom" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            required>
                                    </div>
                                    <div class="form-group hidden">
                                        <label class="text-black" for="id">Identifiant:</label>
                                        <input type="text" name="id" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            readonly>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-black" for="prenom">Prénoms:</label>
                                        <input type="text" name="prenom" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="sexe">Sexe:</label>
                                        <select id="sexe" name="sexe"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            required>
                                            <option value="M">M</option>
                                            <option value="F">F</option>
                                        </select>
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="district">District:</label>
                                        <input type="text" name="district" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="region">Région:</label>
                                        <select id="region" name="region"
                                            class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                            <option value="ABIDJAN">ABIDJAN</option>
                                            <option value="AGNEBY-TIASSA">AGNEBY-TIASSA</option>
                                            <option value="BAGOUÉ">BAGOUÉ</option>
                                            <option value="BAFING">BAFING</option>
                                            <option value="BAS SASSANDRA">BAS SASSANDRA</option>
                                            <option value="BELIER">BELIER</option>
                                            <option value="BÉRÉ">BÉRÉ</option>
                                            <option value="BOUNKANI">BOUNKANI</option>                                         
                                            <option value="BINGERVILLE">BINGERVILLE</option>
                                            <option value="CAVALLY">CAVALLY</option>
                                            <option value="FOLON">FOLON</option>
                                            <option value="GBÈKÈ">GBÈKÈ</option>
                                            <option value="GBÔKLÈ">GBÔKLÈ</option>
                                            <option value="GRAND-PONTS">GRAND-PONTS</option>
                                            <option value="GOH">GOH</option>
                                            <option value="GONTOUGO">GONTOUGO</option>
                                            <option value="GUEMON">GUEMON</option>
                                            <option value="HAUT SASANDRA">HAUT SASANDRA</option>
                                            <option value="HAMBOL">HAMBOL</option>
                                            <option value="IFFOU">IFFOU</option>
                                            <option value="INDENIE DJUABLIN">INDENIE DJUABLIN</option>
                                            <option value="KABADOUGOU">KABADOUGOU</option>
                                            <option value="LAGUNES">LAGUNES</option>
                                            <option value="LOH DJIBOUA">LOH DJIBOUA</option>
                                            <option value="MARAHOUE">MARAHOUE</option>
                                            <option value="MORONOU">MORONOU</option>
                                            <option value="NAWA">NAWA</option>`
                                            <option value="ME">ME</option>
                                            <option value="N'ZI">N'ZI</option>
                                            <option value="PORO">PORO</option>
                                            <option value="SAN PEDRO ">SAN PEDRO</option>
                                            <option value="SUD COMOE ">SUD COMOE</option>
                                            <option value="TCHOLOGO">TCHOLOGO</option>
                                            <option value="TONKPI">TONKPI</option>
                                            <option value="WORODOUGOU">WORODOUGOU</option>
                                            <option value="YAMOUSSOUKRO ">YAMOUSSOUKRO</option>
                                        </select>
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="department">Département:</label>
                                        <input type="text" name="department" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <div class="hidden form-group">
                                        <label class="text-black" for="subprefecture">Sous Prefecture:</label>
                                        <input type="text" name="subprefecture" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="locality">Localité:</label>
                                        <input type="text" name="locality" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="speculationprincipale">Spéculation principale:</label>
                                        <input type="text" name="speculationprincipale" value=""
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6">
                                    </div>

                                    <div class="form-group">
                                        <label class="text-black" for="raison">Motif:</label>
                                        <select id="raison" name="raison"
                                        class="block w-full rounded-md bg-white px-3 py-2.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6" required>
                                        <option value="">Sélectionnez le motif</option> <!-- Option vide -->
                                        <option value="Demande d'information">Demande d'information</option>
                                        <option value="Demande d'enrolement">Demande d'enrolement</option>
                                        <option value="Demande de financement">Demande de financement</option>
                                        <option value="Demande de prêt ">Demande de prêt</option>
                                        <option value="Modification de publication">Modification de publication</option>
                                        <option value="Modification d'offre">Modification d'offre</option>
                                        <option value="Verification des publications">Verification des publications</option>
                                        <option value="Problème technique">Problème technique</option>
                                        <option value="Problème lié à l'application">Problème lié à l'application</option>
                                        <option value="Vérification d'activités">Vérification d'activité</option>
                                        <option value="Conseils ">Conseils</option>
                                        <option value="Autres problèmes">Autres problèmes</option>
                                    </select>
                                    </div>

                                    <div class="col-span-2">
                                        <label class="text-black" for="commentaire">Commentaire:</label>
                                        <textarea id="commentaire" name="commentaire" rows="4"
                                            placeholder="Écrivez votre commentaire ici..."
                                            class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-[#28a745] sm:text-sm/6"></textarea>
                                    </div>

                                    <input type="hidden" name="add_by" value="">

                                    <div class="flex justify-center col-span-2">
                                        <button
                                            class="rounded-md bg-[#28a745] w-full px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#28a745]"
                                            type="submit">Enregistrer</button>
                                    </div>


                                </form>

                            </div>

                        <?php endif; ?>

                        <!-- Ensuite, on boucle pour afficher les détails des utilisateurs -->

                    <?php endif; ?>

                </div>

            </div>

            <!-- Modal structure -->
            <div id="commentModal"
                class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden justify-center items-center z-50">
                <div
                    class="bg-white p-5 rounded-lg max-w-lg w-full absolute right-0 top-1/2 transform -translate-y-1/2 mr-10">
                    <h2 class="text-lg font-bold mb-4">Commentaire Complet</h2>
                    <textarea id="fullCommentText"
                        class="w-full h-64 text-gray-800 p-3 border border-gray-300 rounded-md resize-none"
                        readonly></textarea>
                    <!-- <p id="fullCommentText" class="text-gray-800"></p> -->
                    <button id="closeModal" class="mt-4 py-2 px-4 bg-red-500 text-white rounded">Fermer</button>
                </div>
            </div>



            <script>
                // Fonction pour ouvrir le modal avec le commentaire complet
                document.querySelectorAll('.comment-preview').forEach(item => {
                    item.addEventListener('click', function () {
                        const fullComment = this.getAttribute('data-comment');  // Récupère le commentaire complet
                        document.getElementById('fullCommentText').innerText = fullComment;  // Affiche le commentaire complet
                        document.getElementById('commentModal').classList.remove('hidden');  // Affiche le modal
                    });
                });

                // Fonction pour fermer le modal
                document.getElementById('closeModal').addEventListener('click', function () {
                    document.getElementById('commentModal').classList.add('hidden');  // Cache le modal
                });


            </script>

            <script>
                function closeModalAndReload() {
                    document.querySelector('.fixed').style.display = 'none';
                    location.reload();
                }

            </script>

</body>

</html>