<? 
session_start();
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}
$search = $_GET["search"] ?? "";
$type_search = $_GET["state_search"] ?? "";


if (strlen($search) == 0 && strlen($type_search) == 0) {
  $Query = "SELECT d.id_devise,d.nom,d.numero,d.etat,l.nom as location FROM Devices d JOIN location l ON l.id_location = d.id_location";
}else{
  if (strlen($search) >0) {
     $Query = "SELECT d.id_devise,d.nom,d.numero,d.etat,l.nom as location FROM Devices d JOIN location l ON l.id_location = d.id_location WHERE d.nom LIKE '%$search%'";
  }
  if (strlen($type_search) >0) {
     $Query = "SELECT d.id_devise,d.nom,d.numero,d.etat,l.nom as location FROM Devices d JOIN location l ON l.id_location = d.id_location WHERE d.etat LIKE '%$type_search%'";
  }
  if (strlen($search) >0 && strlen($type_search) >0) {
      $Query = "SELECT d.id_devise,d.nom,d.numero,d.etat,l.nom as location FROM Devices d JOIN location l ON l.id_location = d.id_location WHERE d.nom LIKE '%$search%' AND d.etat LIKE '%$type_search%' ";
  }
  }




$pattern = "/[a-z0-9]/i";
$pattern_num = "/[0-9]/i";
//kpi
$result = mysqli_query($con, $Query);
$all = mysqli_fetch_all($result,MYSQLI_ASSOC);


  $query_unique = mysqli_prepare($con,"SELECT * FROM Devices WHERE numero = ? or numero = ?");
  mysqli_stmt_bind_param($query_unique,"ii",$_POST["serial_number"],$_POST["serial_number_modify"]);
  mysqli_stmt_execute($query_unique);
  $res_check = mysqli_stmt_get_result($query_unique);

  if ($res_check) {
    $length = mysqli_num_rows($res_check);
} else {
    $length = 0;
};

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
if ($_POST["action"]=="ajoute") {
  $check_name = preg_match($pattern,$_POST["name"]);
  $check_num = preg_match($pattern_num,$_POST["serial_number"]);

  if ($check_name == 1&& $check_num ==1 && $length == 0) {
    $lieu = $_POST["location_id"];
    $stmt = mysqli_prepare($con, "INSERT INTO Devices (nom, numero, etat, id_location) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sisi", $_POST["name"], $_POST["serial_number"], $_POST["state"], $lieu);
    mysqli_stmt_execute($stmt);
    unset($_SESSION["ajoute"]);
  }else{
  $retour_creation = 'creation.php?';
  if ($check_name == 0) {
    $retour_creation .= "errur_name&";
  } 
  if ($check_num == 0 || $length !== 0) {
    $retour_creation .= "errur_num";
  } 
  $_SESSION["ajoute"] = $_POST;
  header("Location: $retour_creation");
    exit;
  }
        header('Location: equipement.php');
    exit;

}
if ($_POST["action"]=="modify") {
  $check_name_modify = preg_match($pattern,$_POST["name_modify"]);
  $check_num_modify = preg_match($pattern_num,$_POST["serial_number_modify"]);


  if ($check_name_modify == 1 && $check_num_modify ==1 && $length == 0) {
    $modify = mysqli_prepare($con, "UPDATE Devices SET nom=?, numero=?, etat=?, id_location=? WHERE id_devise=?");
     mysqli_stmt_bind_param($modify, "sisii", $_POST["name_modify"], $_POST["serial_number_modify"], $_POST["state_modify"], $_POST["location_id_modify"], $_POST["id"]);
     mysqli_stmt_execute($modify);
     unset($_SESSION["modify"]);
  }else{
    $retour_modification = 'modify.php?id='.$_POST["id"].'&';
    if ($check_name_modify==0) {
      $retour_modification .= "errur_name_modification&";
    }
    if ($check_num_modify == 0 || $length !== 0) {
      $retour_modification .= "errur_num_modification";
    }
    $_SESSION["modify"] = $_POST;
    header("location: $retour_modification");
    exit;
  }
      header('Location: equipement.php');
    exit;

}
if ($_POST["action"] === "delete") {
   $id_delete = $_POST["id_delete"];
    if ($id_delete) {
        $stmt = mysqli_prepare($con, "DELETE FROM Devices WHERE id_devise = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_delete);
        mysqli_stmt_execute($stmt);
    }
    header('Location: equipement.php');
    exit;
}
}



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
        <li><button data-tab="dashboard" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800"><a href="index.php" class="text-decoration-none text-white">Dashboard</a></button></li>
        <li><button data-tab="liste" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800"><? echo'<a href="equipement.php" class="text-decoration-none text-white">Équipements</a>'?></button></li>
        <li><button data-tab="ajouter" class="tab-btn rounded-md px-3 py-2 hover:bg-slate-800">
            <? echo'<a href="creation.php" class="text-decoration-none text-white">Ajouter</a>'?>
        </button>
    </li>
      </ul>
    </nav>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8">
    <section id="liste" class="tab-section">
      <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Équipements</h1>
      </div>

      <div class="mb-4 hidden rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
        Équipement ajouté avec succès.
      </div>
      <form method="get" method="equipement.php" class="mb-6 grid gap-3 rounded-xl bg-white p-4 shadow-sm sm:grid-cols-[1fr_200px_auto]">
        <input type="text" name="search" placeholder="Rechercher par nom..."value="<?echo $search ?? ""?>"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
        <select name="state_search" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
          <option value="" <?if ($type_search=="") echo "selected"?>>Tous les états</option>
          <option value="En ligne"<?if ($type_search=="En ligne") echo "selected"?>>En ligne</option>
          <option value="Hors ligne" <?if ($type_search=="Hors ligne") echo "selected"?>>Hors ligne</option>
          <option value="En maintenance" <?if ($type_search=="En maintenance") echo "selected"?>>En maintenance</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-900">Filtrer</button>
      </form>
      
      <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
          <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr>
              <th class="px-4 py-3">Nom</th>
              <th class="px-4 py-3">N° de série</th>
              <th class="px-4 py-3">État</th>
              <th class="px-4 py-3">Lieu</th>
              <th class="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?
            foreach($all as $row){ 
            ?>
              <tr class="hover:bg-slate-50">
              <td class="px-4 py-3 font-medium text-slate-900" name="test"><?echo $row["nom"]?></td>
              <td class="px-4 py-3 font-mono text-slate-600"><?echo $row["numero"]?></td>
              <td class="px-4 py-3"><span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700"><? echo $row["etat"]?></span></td>
              <td class="px-4 py-3 text-slate-600"><?echo htmlspecialchars($row["location"]);?></td>
              <td class="px-4 py-3 text-right">
              <form method="GET" action="modify.php" class="inline">
                  <input type="hidden" name="id" value="<?= $row["id_devise"] ?>">
                  <button type="submit" class="rounded-md bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-200">Modifier</button>
                </form>
                <form method="GET" action="delete.php" class="inline">
                  <input type="hidden" name="id_delete" value="<?= $row["id_devise"] ?>">
                  <button type="submit" class="tab-btn ml-1 rounded-md bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-200">Supprimer</button>
                </form>
              </td>
            </tr>
            <? };?>
          </tbody>
        </table>
        <div class="hidden px-4 py-12 text-center text-slate-500">
          <p class="text-lg font-medium">Aucun équipement trouvé.</p>
          <p class="mt-1 text-sm">Essayez un autre filtre ou ajoutez un équipement.</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    &copy; 2026 IoT Admin &middot; Projet YouCode
  </footer>
</body>
</html>