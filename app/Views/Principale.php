<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="<?= base_url('js/style.js') ?>"></script>
</head>
<body>
    <header class="bg-gray-400 h-50px w-full">
    <ul class="flex justify-evenly">
        <li><a href="<?= base_url('livres') ?>">Livre</a></li>
        <li><a href="<?= base_url('Employes') ?>">Employe</a></li>
        <li><a href="<?= base_url('Membres')  ?>">Membre</a></li>
        <li><a href="<?=  base_url('Emprunts')?>">Emprunt</a></li>
    </ul>
    </header>
    <style>
        a{
            color: black ;

        }
        a:hover{
            color: red;
        }
        a:checked{
            color:red;
        }
    </style>
</body>
</html>