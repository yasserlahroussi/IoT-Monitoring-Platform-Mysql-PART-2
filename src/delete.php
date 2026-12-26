<? 
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}
$device_delete = $_GET["id_delete"];
$result = mysqli_query($con,"SELECT * FROM Devices WHERE id_devise = $device_delete");
$row = mysqli_fetch_assoc($result);
$lieu_query = mysqli_query($con,"SELECT nom FROM location WHERE id_location = {$row["id_location"]}");
$lieu = mysqli_fetch_assoc($lieu_query);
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

    <section id="supprimer" class="tab-section">
      <div class="mx-auto max-w-lg">
        <div class="rounded-xl border border-red-200 bg-white p-6 shadow-sm">
          <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-2xl text-red-600">!</div>
          <h1 class="text-center text-xl font-bold text-slate-900">Confirmer la suppression</h1>
          <p class="mt-2 text-center text-sm text-slate-600">
            Voulez-vous vraiment supprimer cet équipement ? Cette action est irréversible.
          </p>
          <dl class="mt-5 divide-y divide-slate-100 rounded-lg bg-slate-50 text-sm">
            <div class="flex justify-between px-4 py-2"><dt class="text-slate-500">Nom</dt><dd class="font-medium"><?echo $row["nom"];?></dd></div>
            <div class="flex justify-between px-4 py-2"><dt class="text-slate-500">N° de série</dt><dd class="font-mono"><?echo $row["numero"];?></dd></div>
            <div class="flex justify-between px-4 py-2"><dt class="text-slate-500">Lieu</dt><dd class="font-medium"><?echo $lieu["nom"];?></dd></div>
          </dl>
          <form action="equipement.php" methode="GET" class="mt-6 flex justify-center gap-3">
          <button type="submit" class="tab-btn rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Annuler</button>
          </form>
          <form method="post" action="equipement.php" class="mt-6 flex justify-center gap-3">
            <input type="hidden" name="id_delete" value="<?echo $_GET["id_delete"]?>">
            <input type="hidden" name="action" value="delete">
            <button type="submit" class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-red-700">Oui, supprimer</button>
          </form>
        </div>
      </div>
    </section>

  </main>

  <footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    &copy; 2026 IoT Admin &middot; Projet YouCode
  </footer>

</body>
</html>