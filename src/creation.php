<? 
session_start();
$ajoute = $_SESSION["ajoute"] ?? "";
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}
$Query = "SELECT * FROM location";
$result = mysqli_query($con, $Query);
$total_location  = mysqli_num_rows($result);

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
<section id="ajouter" class="tab-section">
      <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Ajouter un équipement</h1>
        <?if (isset($_GET["errur_name"]) || isset($_GET["errur_num"])) {?>
          <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
          <ul class="list-inside list-disc space-y-1">
          <? if (isset($_GET["errur_name"])) { ?>
             <li>Nom invalide.</li>
           <? } ?>
         <? if (isset($_GET["errur_num"])) { ?>
         <li>Ce numéro de série existe déjà ou invalide</li>
          <?}?>
          <?};?>
          </ul>
        </div>

        <form method="post" action="equipement.php" class="space-y-5 rounded-xl bg-white p-6 shadow-sm">
          <div>
            <input type="hidden" name="action" value="ajoute">
            <label for="add-name" class="mb-1 block text-sm font-medium text-slate-700">Nom</label>
            <input type="text" id="add-name" name="name" placeholder="Ex : Capteur température A1" value="<?= $ajoute["name"] ?? ""?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
          </div>
          <div>
            <label for="add-serial" class="mb-1 block text-sm font-medium text-slate-700">Numéro de série</label>
            <input type="text" id="add-serial" name="serial_number" value="<?= $ajoute["serial_number"] ?? ""?>"  placeholder="Ex : SN-001-TMP" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
          </div>
          <div>
            <label for="add-state" class="mb-1 block text-sm font-medium text-slate-700">État</label>
            <select id="add-state" name="state" required="" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
              <option value="">-- Choisir un état --</option>
              <option value="En ligne"  <? if (($ajoute["state"] ?? "") == "En ligne") echo "selected"?> >En ligne</option>
              <option value="Hors ligne" <? if (($ajoute["state"] ?? "") == "Hors ligne") echo "selected"?>>Hors ligne</option>
              <option value="En maintenance" <? if (($ajoute["state"] ?? "") == "En maintenance") echo "selected"?>>En maintenance</option>
            </select>
          </div>
          <div>
            <label for="add-location" class="mb-1 block text-sm font-medium text-slate-700">Lieu</label>
            <select id="add-location" name="location_id" required="" value="<?= $ajoute["location_id"] ?? $row["id_location"]?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
              <option value="">-- Choisir un lieu --</option>
              <?
              for ($i=0; $i <$total_location ; $i++) { 
                   $row = mysqli_fetch_assoc($result);
              ?>
               <option value="<?= $row["id_location"] ?>" <? if (($ajoute["location_id"] ?? "") == $row["id_location"]) echo "selected"; ?>><?= $row["nom"] ?></option>
                <?};?>
            </select>
          </div>
          <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-sky-700">Enregistrer</button>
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
