<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Livres</title>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php include_once ('C:\wamp64\www\Projet\app\Views\Principale.php') ?>

    <!-- Conteneur principal avec une marge max et un padding -->
    <div class="max-w-6xl mx-auto p-6">

        <!-- En-tête : Titre + Bouton Ajouter alignés -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Listes des Livres</h1>
            <a href="<?= base_url('livres/creer/') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition duration-200 shadow">
                + Ajouter un livre
            </a>
        </div>

        <?php $id = 1; ?>

        <!-- Tableau stylisé avec Tailwind -->
        <div class="overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="p-3 border-b border-gray-200">Id</th>
                        <th class="p-3 border-b border-gray-200">Num_Employé</th>
                        <th class="p-3 border-b border-gray-200">Titre</th>
                        <th class="p-3 border-b border-gray-200">Auteur</th>
                        <th class="p-3 border-b border-gray-200">Editeur</th>
                        <th class="p-3 border-b border-gray-200">Date d'ajout</th> 
                        <th class="p-3 border-b border-gray-200">Etat</th>
                        <th class="p-3 border-b border-gray-200 text-center" colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($Livres as $livre): ?>    
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-3 font-medium text-gray-900"><?= $id ?></td>
                        <?php $id++; ?>
                        <td class="p-3"><?= $livre['id_employe'] ?></td>
                        <td class="p-3 font-semibold text-gray-800"><?= $livre['titre'] ?></td>
                        <td class="p-3"><?= $livre['auteur'] ?></td>
                        <td class="p-3"><?= $livre['editeur'] ?></td>
                        <td class="p-3 text-gray-500"><?= $livre['date_ajout'] ?></td>
                        <td class="p-3">
                            <!-- Petit badge dynamique selon l'état -->
                            <span class="px-2 py-1 text-xs rounded-full <?= ($livre['etat'] == 'disponible') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                <?= $livre['etat'] ?>
                            </span>
                        </td>
                        <td class="p-3 text-right">
                            <a href="<?= base_url('livres/modifier/' . $livre['id_livre']) ?>" class="text-blue-600 hover:text-blue-800 font-medium">Modifier</a>
                        </td>
                        <td class="p-3 text-left">
                            <a href="<?= base_url('livres/supprimer/' . $livre['id_livre']) ?>" 
                               onclick="return confirm('Êtes-vous sûr ?')" 
                               class="text-red-600 hover:text-red-800 font-medium">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>