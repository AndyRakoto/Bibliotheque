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
        <form action="<?= base_url('Employes/Modification/' .$Employe['id_employe']) ?>" method="post">
            <div class="flex flex-col content-center" >
                <label for="" class="font-bold text-red-400 uppercase">Nom:</label>
                <input type="text" name='nom' value= "<?= $Employe['nom'] ?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label for="" class="font-bold text-red-400 uppercase">Prénom:</label>
                        <input type="text" name='prenom' value=" <?= $Employe['prenom'] ?>" class="rounded border border-blue-200">
            </div>
            <div class="flex flex-col content-center" >
                <label for="" class="font-bold text-red-400 uppercase">Adresse:</label>
                        <input type="text" name="adresse" value="<?=  $Employe['adresse']?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label for="" class="font-bold text-red-400 uppercase">Numero_telephone:</label>
                        <input type="text" name='numero' value="<?= $Employe['num_telephone'] ?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label for="">heure_debut:</label>
                        <input type="text" name="heure_debut" value="<?= $Employe['heure_debut'] ?>" class="rounded border border-blue-200">
            </div>
            <div  class="flex flex-col content-center">
                <label for="" class="font-bold text-red-400 uppercase">heure_fin:</label>
                        <input type="text" name="heure_fin" value="<?= $Employe['heure_fin'] ?>" class="rounded border border-blue-200">
            </div class="flex flex-col content-center">
            <div >
                <label for="" class="font-bold text-red-400 uppercase">jourde travail:</label>
                        <input type="text" name="travail" value="<?= $Employe['jours_travail'] ?>" class="rounded border border-blue-200">
            </div>   
            <input type="submit" value="modifier" class="bg-blue-700 border border-blue-900 p-1 pl-2 pr-2 ml-24 rounded mt-4 text-white">
        </form>
    </div>
     
    
</body>
</html>