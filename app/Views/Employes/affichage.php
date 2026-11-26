<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <?php include_once ('C:\wamp64\www\Projet\app\Views\Principale.php') ?>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">  
            <h1 class="text-2xl font-bold text-gray-800">Liste des Employés</h1>
            <a href="<?= base_url('Employes/creation') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200 shadow">
                + Ajouter un Employe</a>
        </div>
        <div class="overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white">
            <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
            <tr >
                        <th class="p-3 border-b border-gray-200">id</th>
                        <th class="p-3 border-b border-gray-200">Nom</th>
                        <th class="p-3 border-b border-gray-200">Prénom</th>
                        <th class="p-3 border-b border-gray-200">Adresse</th>
                        <th class="p-3 border-b border-gray-200">Numero Telephone</th>
                        <th class="p-3 border-b border-gray-200">heure_debut</th>
                        <th class="p-3 border-b border-gray-200">heure_fin   </th>
                        <th class="p-3 border-b border-gray-200">jours de travail</th>
                    </tr>
                    
        </thead>
        <tbody class="divide-y divide-gray-200">
            <tr class="hover:bg-gray-50 transition duration-150">
            <?php
                        $id=1;
                        foreach($Employe as $Emp):?>
                        <td class="p-3"><?= $id?></td>
                        <?php $id++; ?>
                        <td class="p-3"><?= $Emp['nom'] ?></td>
                        <td class="p-3"><?= $Emp['prenom'] ?></td>
                        <td class="p-3"><?= $Emp['adresse'] ?></td>
                        <td class="p-3"><?= $Emp['num_telephone'] ?> </td>
                        <td class="p-3"><?= $Emp['heure_debut'] ?></td>
                        <td class="p-3"><?= $Emp['heure_fin'] ?></td>
                        <td class="p-3"><?= $Emp['jours_travail'] ?></td>
                        <td class="p-3"><a href="<?= base_url('Employes/modifier/' .$Emp['id_employe']) ?>"  onclick="return verifierMotDePasse(event,'1234')" class="text-blue-600 hover:text-blue-800 font-medium">modifier</a>
                        </td>
                        <td class="p-3"><a href="<?= base_url('Employes/supprimer/' .$Emp['id_employe']) ?>" class="text-red-600 hover:text-red-800 font-medium">supprimer</a></td>
                    </tr>
                    <?php endforeach ?>
        </tbody>
        
            
    </table>
        </div>
    </div>
    <script>
                function verifierMotDePasse(event, motDePasseAttendu) {
                // Empêche le navigateur de suivre le lien immédiatement
                event.preventDefault();

                // Affiche la boîte de dialogue prompt
                const saisie = prompt("Veuillez entrer le mot de passe :");

                // Structure IF pour vérifier le mot de passe
                if (saisie === motDePasseAttendu) {
                    // Si le mot de passe est bon, on redirige vers le lien (href)
                    window.location.href = event.currentTarget.href;
                } else if (saisie !== null) {
                    // Si l'utilisateur a saisi un mauvais mot de passe
                    alert("Mot de passe incorrect !");
                }
                // Si l'utilisateur clique sur "Annuler", rien ne se passe
                }
    </script>
</body>
</html>