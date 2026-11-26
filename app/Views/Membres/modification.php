<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Membre</title>
    <script src="<?= base_url('js/style.js') ?>"></script>
</head>
<body class="bg-gray-100">
    <div class="p-4 mt-40 place-self-center  overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white ">
        <h1 class="text-blue-900 uppercase font-bold text-center">Modifier un Membre</h1>

        <form action="<?= base_url('Membres/modification/' . $membre['id_membre']) ?>" method="post">
            <div  class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Nom :</label>
                <input type="text" name="nom" value="<?= esc($membre['nom']) ?>" required class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Prénom :</label>
                <input type="text" name="prenom" value="<?= esc($membre['prenom']) ?>" required class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Téléphone :</label>
                <input type="text" name="num_telephone" value="<?= esc($membre['num_telephone']) ?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Adresse :</label>
                <input type="text" name="adresse" value="<?= esc($membre['adresse']) ?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <input type="submit" value="Modifier"  class="bg-blue-700 border border-blue-900 p-1 pl-2 pr-2 ml-24 rounded mt-4 text-white">
            </div>
        </form>
        <br>
        <a href="<?= base_url('Membres') ?>">Retour à la liste</a>
    </div>
    
</body>
</html>