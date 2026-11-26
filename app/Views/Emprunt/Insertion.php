<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer un Emprunt</title>
    <script src="<?= base_url('js/style.js') ?>"></script>
</head>
<body class="bg-gray-100">
    <div class="p-4 mt-40 place-self-center  overflow-x-auto shadow-md rounded-lg border border-gray-200 bg-white ">
        <h1 class="text-blue-900 uppercase font-bold text-center">Enregistrer un Emprunt</h1>

        <form action="<?= base_url('Emprunts/insertion') ?>" method="post">
            <div class="flex flex-col content-center" >
                <label class="font-bold text-red-400 uppercase">Livre :</label>
                <select name="id_livre" required class="rounded border border-blue-200">
                    <?php foreach ($livres as $l): ?>
                        <option value="<?= $l['id_livre'] ?>"><?= esc($l['titre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Membre :</label>
                <select name="id_membre" required class="rounded border border-blue-200">
                    <?php foreach ($membres as $m): ?>
                        <option value="<?= $m['id_membre'] ?>"><?= esc($m['nom'] . ' ' . $m['prenom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Employé :</label>
                <select name="id_employe" required class="rounded border border-blue-200">
                    <?php foreach ($employes as $emp): ?>
                        <option value="<?= $emp['id_employe'] ?>"><?= esc($emp['nom'] . ' ' . $emp['prenom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Date d'emprunt :</label>
                <input type="date" name="date_emprunt" required class="rounded border border-blue-200">
            </div>
            <div class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Date de retour prévue :</label>
                <input type="date" name="date_retour_prevue" required class="rounded border border-blue-200">
            </div>
            <div class="flex flex-col content-center">
                <label class="font-bold text-red-400 uppercase">Date de retour effective (optionnel) :</label>
                <input type="date" name="date_retour_effective" class="rounded border border-blue-200">
            </div>
            <div class="flex flex-col content-center">
                <input type="submit" value="Enregistrer" class="bg-blue-700 border border-blue-900 p-1 pl-2 pr-2 ml-24 rounded mt-4 text-white">
            </div>
        </form>
        <br>
        <a href="<?= base_url('Emprunts') ?>">Retour à la liste</a>
    </div>
    
</body>
</html>