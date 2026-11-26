<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="<?= base_url('js/style.js') ?>"></script>
</head>
<body class="bg-gray-100">
    <div class="p-4 mt-40 place-self-center  overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white">
         <h1 class="text-blue-900 uppercase font-bold text-center">Modification d'un Livre</h1>
        <form action="<?= base_url('livres/Modification/' .$book['id_livre']) ?>" method="post">
            <div class="flex flex-col content-center">
                <label for="titre" class="font-bold text-red-400 uppercase ">Titre </label>
                <input type="text" id="titre" name="titre" value="<?= $book['titre'] ?> " class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="auteur" class="font-bold text-red-400 uppercase ">Auteur </label>
                <input type="text" id="auteur" name="auteur" value="<?= $book['auteur'] ?>  " class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="editeur" class="font-bold text-red-400 uppercase ">Éditeur </label>
                <input type="text" id="editeur" name="editeur" value="<?= $book['editeur'] ?> " class="rounded border border-blue-200">
            </div>

            <div class="flex flex-col content-center">
                <label for="etat" class="font-bold text-red-400 uppercase ">État </label>
                <select id="etat" name="etat"  class="rounded border border-blue-200">
                    <option value="disponible" <?= ($book['etat'] == 'disponible') ? 'selected' : '' ?>>Disponible</option>
                    <option value="emprunte" <?= ($book['etat'] == 'emprunte') ? 'selected' : '' ?>>Emprunté</option>
                    <option value="perdu" <?= ($book['etat'] == 'perdu') ? 'selected' : '' ?>>Perdu</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-700 border border-blue-900 p-1 pl-2 pr-2 ml-16 rounded mt-4 text-white">Accepter</button>
        </form>
    </div>
   
</body>
</html>
