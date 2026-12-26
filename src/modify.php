<? 
session_start();
$modify = $_SESSION["modify"] ?? "";
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}
$Query = "SELECT * FROM Devices";
$result = mysqli_query($con, $Query);
$modify_devise_id = $_GET["id"];
$resulta= mysqli_query($con,"SELECT * FROM Devices WHERE $modify_devise_id = id_devise");
$row = mysqli_fetch_assoc($resulta);
$test = mysqli_query($con, "SELECT *FROM location");
$total_location  = mysqli_num_rows($test);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IoT Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

  <header class="bg-slate-900 text-white shadow">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-4">
      <span class="text-lg font-bold tracking-wide">IoT<span class="text-sky-400">Admin</span></span>
      <ul class="flex flex-wrap gap-2 text-sm font-medium">
        <li><button data-tab="dashboard" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800"><? echo'<a href="index.php" class="text-decoration-none text-white">Dashboard</a>'?></button></li>
        <li><button data-tab="liste" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800"><? echo'<a href="equipement.php" class="text-decoration-none text-white">Équipements</a>'?></button></li>
        <li><button data-tab="ajouter" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800">
            <? echo'<a href="creation.php" class="text-decoration-none text-white">Ajouter</a>'?>
        </button>
    </li>
      </ul>
    </nav>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8">
    <section id="modifier" class="tab-section">
      <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Modifier l'équipement</h1>
        <?if (isset($_GET["errur_name_modification"]) || isset($_GET["errur_num_modification"])) {?>
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-6 text-center text-red-800">
        <?if (isset($_GET["errur_name_modification"])) {?>
            <p class="font-semibold">Name Invalide</p>
       <?}?>  
         <?if (isset($_GET["errur_num_modification"])) {?>
            <p class="font-semibold">Numero Invalide</p>
        <?}?>  
        </div>
        <?}?>
        <form method="post" action="equipement.php" class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
          <input type="hidden" name="action" value="modify">
          <input type="hidden" name="id" value="<?echo $row["id_devise"] ?>">
          <div>
            <label for="edit-name" class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
            <input type="text" id="edit-name" name="name_modify" required value=<?echo $modify["name_modify"] ?? $row["nom"]?>
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
          </div>
          <div>
            <label for="edit-serial" class="mb-1 block text-sm font-medium text-slate-700">Numéro de série</label>
            <input type="text" id="edit-serial" name="serial_number_modify" required value=<?echo $modify["serial_number_modify"] ?? $row["numero"]?>
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
          </div>
          <div>
            <label for="edit-state" class="mb-1 block text-sm font-medium text-slate-700">État</label>
            <select id="edit-state" name="state_modify" required value="<?echo $row["etat"]?>"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
                    
              <option value="En ligne" <? if ($modify["state_modify"] == "En ligne" || $row["etat"] == "En ligne") echo "selected"?>>En ligne</option>
              <option value="Hors ligne" <? if ($modify["state_modify"] == "Hors ligne" || $row["etat"] == "Hors ligne") echo "selected"?>>Hors ligne</option>
              <option value="En maintenance" <? if ($modify["state_modify"] == "En maintenance" || $row["etat"] == "En maintenance") echo "selected"?>>En maintenance</option>
            </select>
          </div>
          <div>
            <label for="edit-location" class="mb-1 block text-sm font-medium text-slate-700">Lieu</label>
            <select id="edit-location" name="location_id_modify" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
            <?
            $actueal_lieu = mysqli_query($con, "SELECT * FROM location WHERE id_location = '{$row['id_location']}'");
            $row_lieu = mysqli_fetch_assoc($actueal_lieu);
     
            ?>
            <option value="<?echo $row_lieu["id_location"]?>"><?echo $row_lieu["nom"];?></option>
            <?
              for ($i=0; $i <$total_location ; $i++) { 
                     $lieu = mysqli_fetch_assoc($test);
                if ($lieu["nom"] !== $row_lieu["nom"]) {
              ?>
                <option value=<?echo $lieu["id_location"]?>><?echo $lieu["nom"]?></option>
                <?}};?>
            </select>
          </div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button type="button" data-tab="liste" class="tab-btn rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Annuler</button>
            <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-amber-600">Mettre à jour</button>
          </div>
        </form>
      </div>
    </section>


  </main>

  <footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    &copy; 2026 IoT Admin &middot; Projet YouCode
  </footer>


</body>
</html>