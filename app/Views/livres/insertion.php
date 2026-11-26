<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="<?= base_url('js/style.js') ?>"></script>
</head>
<body class="bg-gray-100">
    <div class="p-4 mt-40 place-self-center  overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white ">
         <h1 class="text-blue-900 uppercase font-bold text-center">Insertion d'un nouveau Livre</h1>
        <form action="<?= base_url('livres/insertion') ?>" method="post">
            <div class="flex flex-col content-center">
                <label for="titre" class="font-bold text-red-400 uppercase">Titre</label>
                <input type="text" id="titre" name="titre" required class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="auteur" class="font-bold text-red-400 uppercase ">Auteur</label>
                <input type="text" id="auteur" name="auteur" required class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="editeur" class="font-bold text-red-400 uppercase">Éditeur</label>
                <input type="text" id="editeur" name="editeur" required class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="etat" class="font-bold text-red-400 uppercase">État</label>
                <select id="etat" name="etat" required class="rounded border border-blue-200">
                    <option value="disponible">Disponible</option>
                    <option value="emprunte">Emprunté</option>
                    <option value="perdu">Perdu</option>
                </select>
            </div>

            <div class="flex flex-col content-center">
                <label for="id_employe" class="font-bold text-red-400 uppercase">Employé responsable</label>
                <select id="id_employe" name="id_employe" required class="rounded border border-blue-200">
                    <?php foreach ($employe as $emp): ?>
                        <option value="<?= $emp['id_employe'] ?>">
                            <?= $emp['nom'] . ' ' . $emp['prenom'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="bg-blue-700 border border-blue-900 p-1 pl-2 pr-2 ml-24 rounded mt-4 text-white">+ Ajouter</button>
        </form>

    </div>
   
</body>
</html>
