<? 
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");
}catch(Exception $e){
    // Check connection
echo "Failed to connect to MySQL: " . $e->getMessage();
exit();
}
//kpi
$Query = "SELECT * FROM Devices";
$result = mysqli_query($con, $Query);
$total_device  = mysqli_num_rows($result);
//enligne
$Query_enligne = "SELECT * FROM Devices WHERE etat = 'en ligne'";
$result_enligne = mysqli_query($con, $Query_enligne);
$total_enligne = mysqli_num_rows($result_enligne);
//en maintennace
$Query_enmaintenance = "SELECT * FROM Devices WHERE etat = 'en maintenance'";
$result_enmantenance = mysqli_query($con, $Query_enmaintenance);
$total_enmaintenance = mysqli_num_rows($result_enmantenance);
//hors ligne
$Query_horsligne = "SELECT * FROM Devices WHERE etat = 'hors ligne'";
$result_horsligne = mysqli_query($con, $Query_horsligne);
$total_horsligne = mysqli_num_rows($result_enmantenance);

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

    <section id="dashboard" class="tab-section">
      <h1 class="mb-6 text-2xl font-bold">Dashboard</h1>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border-l-4 border-sky-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium uppercase tracking-wide text-slate-500">Total équipements</p>
          <p class="mt-2 text-4xl font-bold text-slate-900"><?echo $total_device ?></p>
        </div>
        <div class="rounded-xl border-l-4 border-green-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium uppercase tracking-wide text-slate-500">En ligne</p>
          <p class="mt-2 text-4xl font-bold text-green-600"><?echo $total_enligne?></p>
        </div>
        <div class="rounded-xl border-l-4 border-red-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium uppercase tracking-wide text-slate-500">Hors ligne</p>
          <p class="mt-2 text-4xl font-bold text-red-600"><? echo $total_horsligne?></p>
        </div>
        <div class="rounded-xl border-l-4 border-amber-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium uppercase tracking-wide text-slate-500">En maintenance</p>
          <p class="mt-2 text-4xl font-bold text-amber-600"><? echo $total_enmaintenance?></p>
        </div>
      </div>
      <div class="mt-8 flex flex-wrap gap-3">
        <button data-tab="liste" class="tab-btn rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-sky-700"><? echo'<a href="equipement.php" class="text-decoration-none">Voir les équipement</a>'?></button>
        <button data-tab="ajouter" class="tab-btn rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"> <? echo'<a href="creation.php" class="text-decoration-none">+ Ajouter un équipement</a>'?>
      </div></button>
    </section>

  </main>

  <footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    &copy; 2026 IoT Admin &middot; Projet YouCode
  </footer>

  <!-- <script>
    const sections = document.querySelectorAll('.tab-section');
    const buttons = document.querySelectorAll('.tab-btn');
    const navButtons = document.querySelectorAll('header .tab-btn');

    function showTab(id) {
      sections.forEach(s => s.classList.toggle('hidden', s.id !== id));
      navButtons.forEach(b => b.classList.toggle('bg-slate-700', b.dataset.tab === id));
      window.scrollTo(0, 0);
    }

    buttons.forEach(b => b.addEventListener('click', () => showTab(b.dataset.tab)));
    showTab('dashboard');
  </script> -->
</body>
</html>