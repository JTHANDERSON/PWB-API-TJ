<?php
require_once 'connexion.php';

$erreurs = [];
$success = false;

// Valeurs par défaut (pour ré-afficher le formulaire)
$titre = '';
$description = '';
$priorite = '0';
$statut = 'todo';
$date_echeance = '';



// Traitement du formulaire (comme ajouter_projet.php)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ici le code d'ajout 



    // 1) Récupération + nettoyage minimal
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = (string)($_POST['priorite'] ?? '0');
    $statut = $_POST['statut'] ?? 'todo';
    $date_echeance = trim($_POST['date_echeance'] ?? '');

    // 2) Validation côté serveur
    if ($titre === '') {
        $erreurs[] = "Le titre est obligatoire.";
    } elseif (mb_strlen($titre) > 255) {
        $erreurs[] = "Le titre est trop long (max 255 caractères).";
    }

    // priorité 0 à 5
    $prio_int = filter_var($priorite, FILTER_VALIDATE_INT);
    if ($prio_int === false || $prio_int < 0 || $prio_int > 5) {
        $erreurs[] = "La priorité doit être un nombre entre 0 et 5.";
    }

    // statut autorisé
    $statuts_valides = ['todo', 'progress', 'done'];
    if (!in_array($statut, $statuts_valides, true)) {
        $erreurs[] = "Statut invalide.";
    }

    // date_echeance: autoriser vide OU YYYY-MM-DD
    if ($date_echeance !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $date_echeance);
        $ok = $d && $d->format('Y-m-d') === $date_echeance;
        if (!$ok) {
            $erreurs[] = "La date d'échéance doit être au format AAAA-MM-JJ.";
        }
    } else {
        $date_echeance = null; // pour INSERT en NULL
    }

    // 3) INSERT si pas d'erreurs
    if (empty($erreurs)) {
        $stmt = $pdo->prepare("
            INSERT INTO taches (titre, description, priorite, statut, date_echeance)
            VALUES (:titre, :description, :priorite, :statut, :date_echeance)
        ");

        $stmt->execute([
            ':titre' => $titre,
            ':description' => ($description === '' ? null : $description),
            ':priorite' => $prio_int,
            ':statut' => $statut,
            ':date_echeance' => $date_echeance
        ]);

        $success = true;

        // Option: vider le formulaire après succès
        $titre = '';
        $description = '';
        $priorite = '0';
        $statut = 'todo';
        $date_echeance = '';
    }



}
?>




<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ajouter une tâche</title>

  <style>
    :root{
      --glass-bg: rgba(255,255,255,.08);
      --glass-brd: rgba(255,255,255,.18);
      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.72);
      --field: rgba(255,255,255,.10);
      --field-brd: rgba(255,255,255,.16);
      --focus: rgba(165, 206, 255, .65);
      --shadow: 0 20px 60px rgba(0,0,0,.45);
    }

    *{ box-sizing:border-box; }
    body{
      margin:0;
      min-height:100vh;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      color: var(--text);
      background:
        radial-gradient(900px 500px at 20% 75%, rgba(82, 238, 255, .25), transparent 60%),
        radial-gradient(700px 450px at 80% 70%, rgba(190, 90, 255, .25), transparent 60%),
        radial-gradient(700px 450px at 70% 20%, rgba(120, 200, 255, .22), transparent 60%),
        linear-gradient(135deg, #0b1633 0%, #091228 55%, #071022 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding: 28px 16px;
      overflow:hidden;
    }

    /* “Burbujas” decorativas */
    .blob{
      position:absolute;
      border-radius: 999px;
      filter: blur(0.2px);
      opacity:.95;
      pointer-events:none;
      transform: translateZ(0);
    }
    .b1{ width:170px; height:170px; left: 6%; top: 55%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), rgba(176, 120, 255, .55), rgba(120, 80, 255, .25));
      filter: blur(0.5px);
    }
    .b2{ width:220px; height:220px; right: 10%; top: 18%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), rgba(120, 220, 255, .55), rgba(0, 120, 255, .20));
      filter: blur(0.6px);
    }
    .b3{ width:260px; height:260px; right: 6%; bottom: 18%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.45), rgba(200, 90, 255, .55), rgba(100, 70, 255, .22));
      filter: blur(0.7px);
    }
    .b4{ width:190px; height:190px; left: 22%; bottom: 8%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.45), rgba(80, 230, 255, .55), rgba(0, 140, 255, .18));
      filter: blur(0.7px);
      opacity:.75;
    }

    /* Contenedor glass */
    .wrap{
      width: min(720px, 96vw);
      position:relative;
      z-index:2;
    }

    .card{
      border-radius: 18px;
      background: var(--glass-bg);
      border: 1px solid var(--glass-brd);
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      padding: 22px 22px 18px;
      position:relative;
      overflow:hidden;
    }

    /* borde “glow” */
    .card::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius: 18px;
      padding:1px;
      background: linear-gradient(135deg,
        rgba(255,255,255,.35),
        rgba(255,255,255,.06),
        rgba(255,255,255,.22)
      );
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      pointer-events:none;
    }

    .header{
      text-align:center;
      margin-bottom: 14px;
    }
    .header h1{
      margin: 0 0 6px;
      font-size: 28px;
      font-weight: 750;
      letter-spacing: .2px;
    }
    .header p{
      margin:0;
      color: var(--muted);
      font-size: 14px;
    }

    .alert{
      border-radius: 12px;
      padding: 12px 14px;
      margin: 14px 0;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .alert ul{ margin: 8px 0 0 18px; }
    .alert-error{
      border-color: rgba(255, 120, 120, .35);
      background: rgba(255, 120, 120, .10);
    }
    .alert-success{
      border-color: rgba(120, 255, 170, .30);
      background: rgba(120, 255, 170, .10);
    }

    form{ margin-top: 6px; }

    label{
      display:block;
      margin: 12px 0 8px;
      font-weight: 650;
      font-size: 13px;
      color: rgba(255,255,255,.85);
    }

    .field{
      width: 100%;
      padding: 12px 12px;
      border-radius: 12px;
      border: 1px solid var(--field-brd);
      background: var(--field);
      color: var(--text);
      outline: none;
      font-size: 14px;
      transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
      box-shadow: 0 8px 24px rgba(0,0,0,.18) inset;
    }

    .field::placeholder{ color: rgba(255,255,255,.55); }

    .field:focus{
      border-color: rgba(165, 206, 255, .75);
      box-shadow: 0 0 0 4px rgba(120, 190, 255, .18);
      background: rgba(255,255,255,.12);
    }

    textarea.field{ min-height: 120px; resize: vertical; }

    .row{
      display:flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .col{
      flex: 1 1 220px;
    }

    .actions{
      display:flex;
      gap: 12px;
      margin-top: 16px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding: 11px 16px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,.18);
      background: rgba(255,255,255,.08);
      color: var(--text);
      text-decoration:none;
      cursor:pointer;
      font-weight: 650;
      min-width: 160px;
      transition: transform .08s ease, background .15s ease, border-color .15s ease;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .btn:hover{
      background: rgba(255,255,255,.12);
      border-color: rgba(255,255,255,.26);
      transform: translateY(-1px);
    }
    .btn:active{ transform: translateY(0px); }

    .btn-primary{
      background: linear-gradient(135deg, rgba(120, 190, 255, .35), rgba(170, 120, 255, .25));
      border-color: rgba(165, 206, 255, .35);
    }

    .footer-note{
      text-align:center;
      margin-top: 14px;
      color: rgba(255,255,255,.65);
      font-size: 12px;
    }

    /* ===== FIX DROPDOWNS (select / option) ===== */

    select.field{
        background-color: rgba(255,255,255,.12);
        color: rgba(255,255,255,.92);
    }

    select.field option{
        background-color: #1a2238;
        color: #ffffff;
    }

    select.field option:hover{
        background-color: #2a3352;
    }

    select.field option:checked{
        background-color: #3b4a7a;
        color: #ffffff;
    }





  </style>
</head>

<body>
  <!-- blobs decorativos -->
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>
  <div class="blob b4"></div>

  <div class="wrap">
    <div class="card">

      <div class="header">
        <h1>Ajouter une tâche</h1>
        <p>Formulaire en style glassmorphism</p>
      </div>

      <?php if (!empty($erreurs)): ?>
        <div class="alert alert-error">
          <strong>Erreurs :</strong>
          <ul>
            <?php foreach ($erreurs as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          Tâche ajoutée avec succès !
        </div>
      <?php endif; ?>

      <form method="POST" action="ajouter.php">
        <label for="titre">Titre *</label>
        <input
          class="field"
          type="text"
          id="titre"
          name="titre"
          placeholder="Ex: Réviser SQL"
          value="<?= htmlspecialchars($titre) ?>"
          required
        />

        <label for="description">Description</label>
        <textarea
          class="field"
          id="description"
          name="description"
          placeholder="Détails de la tâche..."
        ><?= htmlspecialchars($description) ?></textarea>

        <div class="row">
          <div class="col">
            <label for="priorite">Priorité (0 à 5)</label>
            <select class="field" id="priorite" name="priorite">
              <?php for ($i = 0; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ((string)$i === (string)$priorite) ? 'selected' : '' ?>>
                  <?= $i ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="col">
            <label for="statut">Statut</label>
            <select class="field" id="statut" name="statut">
              <option value="todo" <?= $statut === 'todo' ? 'selected' : '' ?>>todo</option>
              <option value="progress" <?= $statut === 'progress' ? 'selected' : '' ?>>progress</option>
              <option value="done" <?= $statut === 'done' ? 'selected' : '' ?>>done</option>
            </select>
          </div>
        </div>

        <label for="date_echeance">Date d'échéance</label>
        <input
          class="field"
          type="date"
          id="date_echeance"
          name="date_echeance"
          value="<?= htmlspecialchars((string)$date_echeance) ?>"
        />

        <div class="actions">
          <button class="btn btn-primary" type="submit">Ajouter</button>
          <a class="btn" href="index.php">Retour</a>
        </div>

        <div class="footer-note">
          JOSE TOMAS HERNANDEZ 
        </div>
      </form>

    </div>
  </div>
</body>
</html>
