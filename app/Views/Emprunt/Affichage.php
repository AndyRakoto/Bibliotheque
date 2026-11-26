<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Emprunts</title>
</head>
<body class="bg-gray-50 text-gray-800">
      <?php include_once ('C:\wamp64\www\Projet\app\Views\Principale.php') ?>
    <div class="max-w-6xl mx-auto p-6">
            <div class="flex justify-between items-center mb-6">
             <h1 class="text-2xl font-bold text-gray-800">Liste des Emprunts</h1>
             <a href="<?= base_url('Emprunts/Ajouter') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200 shadow">
               + Ajouter un emprunt</a>
      </div>
    <br><br>
    <div class="overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white">
            <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
            <tr>
                <th class="p-3 border-b border-gray-200">#</th>
                <th class="p-3 border-b border-gray-200">ID Livre</th>
                <th class="p-3 border-b border-gray-200">ID Membre</th>
                <th class="p-3 border-b border-gray-200">ID Employé</th>
                <th class="p-3 border-b border-gray-200">Date d'emprunt</th>
                <th class="p-3 border-b border-gray-200">Retour Prévu</th>
                <th class="p-3 border-b border-gray-200">Retour Effectif</th>
                <th class="p-3 border-b border-gray-200" colspan="2">Actions</th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php $i = 1; foreach ($emprunts as $e): ?>
        <tr  class="hover:bg-gray-50 transition duration-150">
            <td class="p-3"><?= $i++ ?></td>
            <td class="p-3"><?= esc($e['id_livre']) ?></td>
            <td class="p-3"><?= esc($e['id_membre']) ?></td>
            <td class="p-3"><?= esc($e['id_employe']) ?></td>
            <td class="p-3"><?= esc($e['date_emprunt']) ?></td>
            <td class="p-3"><?= esc($e['date_retour_prevue']) ?></td>
            <td class="p-3"><?= esc($e['date_retour_effective']) ?></td>
            <td class="p-3"><a href="<?= base_url('Emprunts/modifier/' . $e['id_emprunt']) ?>" class="text-blue-600 hover:text-blue-800 font-medium">Modifier</a></td>
            <td class="p-3"><a href="<?= base_url('Emprunts/supprimer/' . $e['id_emprunt']) ?>" onclick="return confirm('Supprimer cet emprunt ?')" class="text-red-600 hover:text-red-800 font-medium">
                Supprimer</a></td>
        </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
    </div>
    
    </div>
      
</body>
</html>