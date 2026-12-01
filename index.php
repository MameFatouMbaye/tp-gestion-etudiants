<?php
require "connexion.php";

// ==========================================
// PARTIE ÉTUDIANTS
// ==========================================
if(isset($_GET['supprimer_etu'])){
  $matricule = $_GET['supprimer_etu'];
  mysqli_query($connexion, "DELETE FROM etudiants WHERE matricule='$matricule'");
  header("Location: index.php");
}

if(isset($_POST['ajouter_etu'])){
  $matricule = $_POST['matricule'];
  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $dateNais = $_POST['dateNais'];
  $email = $_POST['email'];
  $id_filiere = $_POST['id_filiere'];
  $id_niveau = $_POST['id_niveau'];
  
  mysqli_query($connexion, "INSERT INTO etudiants(matricule, nom, prenom, dateNais, email, id_filiere, id_niveau) 
  VALUES('$matricule', '$nom', '$prenom', '$dateNais', '$email', '$id_filiere', '$id_niveau')");
  header("Location: index.php");
}

if(isset($_POST['modifier_etu'])){
  $matricule = $_POST['matricule_original'];
  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $dateNais = $_POST['dateNais'];
  $email = $_POST['email'];
  $id_filiere = $_POST['id_filiere'];
  $id_niveau = $_POST['id_niveau'];
  
  mysqli_query($connexion, "UPDATE etudiants SET nom='$nom', prenom='$prenom', dateNais='$dateNais', email='$email', id_filiere='$id_filiere', id_niveau='$id_niveau' WHERE matricule='$matricule'");
  header("Location: index.php");
}

// ==========================================
// PARTIE FILIERES
// ==========================================
if(isset($_GET['supprimer_fil'])){
  $id = $_GET['supprimer_fil'];
  @mysqli_query($connexion, "DELETE FROM filieres WHERE id_filiere=$id");
  header("Location: index.php");
}

if(isset($_POST['ajouter_fil'])){
  $code = $_POST['code_fil'];
  $lib = $_POST['libelle_fil'];
  mysqli_query($connexion, "INSERT INTO filieres(code_filiere, libelle) VALUES('$code', '$lib')");
  header("Location: index.php");
}

if(isset($_POST['modifier_fil'])){
  $id = $_POST['id_fil'];
  $code = $_POST['code_fil'];
  $lib = $_POST['libelle_fil'];
  mysqli_query($connexion, "UPDATE filieres SET code_filiere='$code', libelle='$lib' WHERE id_filiere=$id");
  header("Location: index.php");
}

// ==========================================
// PARTIE NIVEAUX
// ==========================================
if(isset($_GET['supprimer_niv'])){
  $id = $_GET['supprimer_niv'];
  @mysqli_query($connexion, "DELETE FROM niveau WHERE id_niveau=$id");
  header("Location: index.php");
}

if(isset($_POST['ajouter_niv'])){
  $code = $_POST['code_niv'];
  $lib = $_POST['libelle_niv'];
  mysqli_query($connexion, "INSERT INTO niveau(code_niveau, libelle_niveau) VALUES('$code', '$lib')");
  header("Location: index.php");
}

if(isset($_POST['modifier_niv'])){
  $id = $_POST['id_niv'];
  $code = $_POST['code_niv'];
  $lib = $_POST['libelle_niv'];
  mysqli_query($connexion, "UPDATE niveau SET code_niveau='$code', libelle_niveau='$lib' WHERE id_niveau=$id");
  header("Location: index.php");
}

// RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE
$sql_etu = "SELECT e.*, f.libelle, n.libelle_niveau FROM etudiants e LEFT JOIN filieres f ON e.id_filiere = f.id_filiere LEFT JOIN niveau n ON e.id_niveau = n.id_niveau";
$res_etu = mysqli_query($connexion, $sql_etu);

$res_fil = mysqli_query($connexion, "SELECT * FROM filieres");
$res_niv = mysqli_query($connexion, "SELECT * FROM niveau");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Étudiants</title>
    <style>
        
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: lightblue; /* Fond bleu clair */
    }

    h1 {
        text-align: center;
        color: darkblue; /* Titre en bleu foncé */
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin-bottom: 20px;
        background-color: white; /* Tableau en blanc */
    }

    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: lightgray; /* En-tête du tableau en gris clair */
    }

    form {
        margin-bottom: 20px;
        background-color: white; /* Formulaire en blanc */
        padding: 10px;
        border: 1px solid black;
    }

    input, select, button {
        margin: 5px 0;
        padding: 5px;
    }

    button {
        background-color: green; /* Bouton en vert */
        color: white;
        cursor: pointer;
    }

    </style>
</head>
<body>

<h1>Gestion des Étudiants</h1>

<!-- ================= ETUDIANTS ================= -->
<h2>1. Ajouter un étudiant</h2>
<form method="POST">
  Matricule: <input name="matricule" required>
  Nom: <input name="nom" required>
  Prénom: <input name="prenom" required>
  Date de naissance: <input type="date" name="dateNais" required>
  Email: <input type="email" name="email" required>
  Filière: 
  <select name="id_filiere" required>
    <?php while ($f = mysqli_fetch_assoc($res_fil)) { echo "<option value='{$f['id_filiere']}'>{$f['libelle']}</option>"; } ?>
  </select>
  Niveau: 
  <select name="id_niveau" required>
    <?php while ($n = mysqli_fetch_assoc($res_niv)) { echo "<option value='{$n['id_niveau']}'>{$n['libelle_niveau']}</option>"; } ?>
  </select>
  <button name="ajouter_etu">Ajouter l'étudiant</button>
</form>

<h3>Liste des étudiants</h3>
<table>
<tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Date</th><th>Email</th><th>Filière</th><th>Niveau</th><th>Action</th></tr>
<?php while($u = mysqli_fetch_assoc($res_etu)){ ?>
<tr>
  <td><?= $u['matricule'] ?></td><td><?= $u['nom'] ?></td><td><?= $u['prenom'] ?></td>
  <td><?= $u['dateNais'] ?></td><td><?= $u['email'] ?></td><td><?= $u['libelle'] ?></td><td><?= $u['libelle_niveau'] ?></td>
  <td>
    <a href="index.php?modifier_etu=<?= $u['matricule'] ?>">Modifier</a> | 
    <a href="index.php?supprimer_etu=<?= $u['matricule'] ?>">Supprimer</a>
  </td>
</tr>
<?php } ?>
</table>

<?php if(isset($_GET['modifier_etu'])){ 
  $mat = $_GET['modifier_etu']; $r = mysqli_query($connexion, "SELECT * FROM etudiants WHERE matricule='$mat'"); $m = mysqli_fetch_assoc($r);
  if($m) { ?>
  <h3>Modifier l'étudiant <?= $m['nom'] ?></h3>
  <form method="POST">
    <input type="hidden" name="matricule_original" value="<?= $m['matricule'] ?>">
    Nom: <input name="nom" value="<?= $m['nom'] ?>">
    Prénom: <input name="prenom" value="<?= $m['prenom'] ?>">
    Date: <input type="date" name="dateNais" value="<?= $m['dateNais'] ?>">
    Email: <input name="email" value="<?= $m['email'] ?>">
    Filière: <select name="id_filiere"><?php $f2=mysqli_query($connexion,"SELECT * FROM filieres"); while($f=mysqli_fetch_assoc($f2)){ $s=($f['id_filiere']==$m['id_filiere'])?"selected":""; echo "<option value='{$f['id_filiere']}' $s>{$f['libelle']}</option>"; } ?></select>
    Niveau: <select name="id_niveau"><?php $n2=mysqli_query($connexion,"SELECT * FROM niveau"); while($n=mysqli_fetch_assoc($n2)){ $s=($n['id_niveau']==$m['id_niveau'])?"selected":""; echo "<option value='{$n['id_niveau']}' $s>{$n['libelle_niveau']}</option>"; } ?></select>
    <button name="modifier_etu">Enregistrer</button>
  </form>
<?php } } ?>

<hr>

<!-- ================= FILIERES ================= -->
<h2>2. Ajouter une filière</h2>
<form method="POST">
  Code: <input name="code_fil" required>
  Libellé: <input name="libelle_fil" required>
  <button name="ajouter_fil">Ajouter la filière</button>
</form>

<h3>Liste des filières</h3>
<table>
<tr><th>ID</th><th>Code</th><th>Libellé</th><th>Action</th></tr>
<?php $res_fil2 = mysqli_query($connexion, "SELECT * FROM filieres"); while($f = mysqli_fetch_assoc($res_fil2)){ ?>
<tr>
  <td><?= $f['id_filiere'] ?></td><td><?= $f['code_filiere'] ?></td><td><?= $f['libelle'] ?></td>
  <td><a href="index.php?modifier_fil=<?= $f['id_filiere'] ?>">Modifier</a> | <a href="index.php?supprimer_fil=<?= $f['id_filiere'] ?>">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php if(isset($_GET['modifier_fil'])){ 
  $id = $_GET['modifier_fil']; $r = mysqli_query($connexion, "SELECT * FROM filieres WHERE id_filiere=$id"); $m = mysqli_fetch_assoc($r);
  if($m) { ?>
  <h3>Modifier la filière</h3>
  <form method="POST">
    <input type="hidden" name="id_fil" value="<?= $m['id_filiere'] ?>">
    Code: <input name="code_fil" value="<?= $m['code_filiere'] ?>">
    Libellé: <input name="libelle_fil" value="<?= $m['libelle'] ?>">
    <button name="modifier_fil">Enregistrer</button>
  </form>
<?php } } ?>

<hr>

<!-- ================= NIVEAUX ================= -->
<h2>3. Ajouter un niveau</h2>
<form method="POST">
  Code: <input name="code_niv" required>
  Libellé: <input name="libelle_niv" required>
  <button name="ajouter_niv">Ajouter le niveau</button>
</form>

<h3>Liste des niveaux</h3>
<table>
<tr><th>ID</th><th>Code</th><th>Libellé</th><th>Action</th></tr>
<?php $res_niv2 = mysqli_query($connexion, "SELECT * FROM niveau"); while($n = mysqli_fetch_assoc($res_niv2)){ ?>
<tr>
  <td><?= $n['id_niveau'] ?></td><td><?= $n['code_niveau'] ?></td><td><?= $n['libelle_niveau'] ?></td>
  <td><a href="index.php?modifier_niv=<?= $n['id_niveau'] ?>">Modifier</a> | <a href="index.php?supprimer_niv=<?= $n['id_niveau'] ?>">Supprimer</a></td>
</tr>
<?php } ?>
</table>

<?php if(isset($_GET['modifier_niv'])){ 
  $id = $_GET['modifier_niv']; $r = mysqli_query($connexion, "SELECT * FROM niveau WHERE id_niveau=$id"); $m = mysqli_fetch_assoc($r);
  if($m) { ?>
  <h3>Modifier le niveau</h3>
  <form method="POST">
    <input type="hidden" name="id_niv" value="<?= $m['id_niveau'] ?>">
    Code: <input name="code_niv" value="<?= $m['code_niveau'] ?>">
    Libellé: <input name="libelle_niv" value="<?= $m['libelle_niveau'] ?>">
    <button name="modifier_niv">Enregistrer</button>
  </form>
<?php } } ?>

</body>
</html>