<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Membres</title>
</head>
<body>
     <?php include_once ('C:\wamp64\www\Projet\app\Views\Principale.php') ?>
     <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Liste des Membres</h1>
            <a href="<?= base_url('Membres/Ajouter') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200 shadow">
                + Ajouter un membre</a>
        </div>
        <br><br>

        <div class="overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                    <th class="p-3 border-b border-gray-200">#</th>
                    <th class="p-3 border-b border-gray-200">Nom</th>
                    <th class="p-3 border-b border-gray-200">Prénom</th>
                    <th class="p-3 border-b border-gray-200">Téléphone</th>
                    <th class="p-3 border-b border-gray-200">Adresse</th>
                    <th class="p-3 border-b border-gray-200">Date d'ajout</th>
                    <th class="p-3 border-b border-gray-200 text-center" colspan="2">Actions</th>
                </tr>
                </thead> 
                <tbody class="divide-y divide-gray-200">
                        <?php $i = 1; foreach ($membres as $m): ?>
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-3"><?= $i++ ?></td>
                        <td class="p-3"><?= esc($m['nom']) ?></td>
                        <td class="p-3"><?= esc($m['prenom']) ?></td>
                        <td class="p-3"><?= esc($m['num_telephone']) ?></td>
                        <td class="p-3"><?= esc($m['adresse']) ?></td>
                        <td class="p-3"><?= esc($m['date_ajout']) ?></td>
                        <td class="p-3 text-left"><a href="<?= base_url('Membres/modifier/' . $m['id_membre']) ?>"class="text-blue-600 hover:text-blue-800 font-medium">Modifier</a></td>
                        <td class="p-3 text-right"><a href="<?= base_url('Membres/supprimer/' . $m['id_membre']) ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce membre ?')"
                        class="text-red-600 hover:text-red-800 font-medium">Supprimer</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                
            </table>

        </div>
        

     </div>
    
</body>
</html>