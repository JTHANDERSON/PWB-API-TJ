
<?php
require_once 'connexion.php';

// Récupérer toutes les tâches (comme les projets en Session 2)
$stmt = $pdo->query("SELECT * FROM taches ORDER BY priorite DESC, date_echeance ASC");
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
/*
var_dump($taches);
*/

/*
$i=0;
while($i<count($taches)){
    echo $taches[$i]['titre'] .'<br>';
    $i = $i + 1;
}
*/


// NOUVEAU : Regrouper par statut
$groupes = [
    'todo' => [],
    'progress' => [],
    'done' => []
];

foreach($taches as $tache) {
    $groupes[$tache['statut']][] = $tache;
}
/*
var_dump($groupes);
*/
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title> Tâches</title>

  <style>
    :root{
      --glass-bg: rgba(255,255,255,.08);
      --glass-brd: rgba(255,255,255,.18);
      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.70);
      --shadow: 0 20px 60px rgba(0,0,0,.45);
      --field: rgba(255,255,255,.10);
      --field-brd: rgba(255,255,255,.16);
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
      padding: 24px 16px 40px;
      overflow-x:hidden;
    }

    /* Burbujas decorativas */
    .blob{
      position:fixed;
      border-radius: 999px;
      opacity:.95;
      pointer-events:none;
      z-index:0;
      transform: translateZ(0);
    }
    .b1{ width:180px; height:180px; left: 5%; top: 62%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), rgba(176, 120, 255, .55), rgba(120, 80, 255, .25));
      filter: blur(0.6px);
    }
    .b2{ width:240px; height:240px; right: 10%; top: 14%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.55), rgba(120, 220, 255, .55), rgba(0, 120, 255, .20));
      filter: blur(0.7px);
    }
    .b3{ width:280px; height:280px; right: 6%; bottom: 12%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.45), rgba(200, 90, 255, .55), rgba(100, 70, 255, .22));
      filter: blur(0.8px);
    }
    .b4{ width:210px; height:210px; left: 22%; bottom: 6%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.45), rgba(80, 230, 255, .55), rgba(0, 140, 255, .18));
      filter: blur(0.8px);
      opacity:.75;
    }

    .wrap{
      width: min(1100px, 96vw);
      margin: 0 auto;
      position:relative;
      z-index:1;
    }

    /* Header glass */
    .topbar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 14px;
      padding: 16px 18px;
      border-radius: 16px;
      background: var(--glass-bg);
      border: 1px solid var(--glass-brd);
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      position:relative;
      overflow:hidden;
      margin-bottom: 16px;
    }
    .topbar::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius: 16px;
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

    .brand h1{ margin:0; font-size: 22px; font-weight: 800; }
    .brand p{ margin:3px 0 0; color: var(--muted); font-size: 13px; }

    .actions{
      display:flex;
      gap: 10px;
      flex-wrap:wrap;
      justify-content:flex-end;
    }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding: 10px 14px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,.18);
      background: rgba(255,255,255,.08);
      color: var(--text);
      text-decoration:none;
      cursor:pointer;
      font-weight: 650;
      transition: transform .08s ease, background .15s ease, border-color .15s ease;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      min-width: 140px;
    }
    .btn:hover{
      background: rgba(255,255,255,.12);
      border-color: rgba(255,255,255,.26);
      transform: translateY(-1px);
    }
    .btn-primary{
      background: linear-gradient(135deg, rgba(120, 190, 255, .35), rgba(170, 120, 255, .25));
      border-color: rgba(165, 206, 255, .35);
    }

    /* Board */
    .board{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    @media (max-width: 980px){
      .board{ grid-template-columns: 1fr; }
      .btn{ min-width: unset; }
    }

    .col{
      background: var(--glass-bg);
      border: 1px solid var(--glass-brd);
      border-radius: 16px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      padding: 12px;
      position:relative;
      overflow:hidden;
      min-height: 260px;
    }
    .col::before{
      content:"";
      position:absolute;
      inset:0;
      border-radius: 16px;
      padding:1px;
      background: linear-gradient(135deg,
        rgba(255,255,255,.28),
        rgba(255,255,255,.05),
        rgba(255,255,255,.18)
      );
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      pointer-events:none;
    }

    .col-header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 10px;
      padding: 6px 6px 10px;
      position:relative;
      z-index:1;
    }
    .col-title{
      display:flex;
      align-items:center;
      gap: 10px;
      font-weight: 800;
      letter-spacing:.3px;
    }
    .dot{
      width:10px; height:10px; border-radius:999px;
      background: rgba(255,255,255,.6);
      box-shadow: 0 0 0 4px rgba(255,255,255,.08);
    }
    .dot.todo{ background: rgba(120, 190, 255, .95); }
    .dot.progress{ background: rgba(190, 120, 255, .95); }
    .dot.done{ background: rgba(120, 255, 170, .95); }

    .count{
      font-size: 12px;
      color: rgba(255,255,255,.82);
      background: rgba(255,255,255,.08);
      border: 1px solid rgba(255,255,255,.12);
      padding: 2px 10px;
      border-radius: 999px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }

    .cards{ position:relative; z-index:1; padding: 2px 4px 6px; }

    .empty{
      color: rgba(255,255,255,.65);
      font-size: 13px;
      padding: 10px 6px;
    }

    .card{
      border-radius: 14px;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(255,255,255,.07);
      box-shadow: 0 16px 40px rgba(0,0,0,.25);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      padding: 12px;
      margin-bottom: 10px;
      position:relative;
      overflow:hidden;
    }

    .card-top{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 10px;
    }
    .title{
      margin:0;
      font-weight: 800;
      font-size: 15px;
      line-height: 1.25;
    }
    .desc{
      margin: 8px 0 10px;
      color: rgba(255,255,255,.75);
      font-size: 13px;
      line-height: 1.35;
      white-space: pre-wrap;
    }

    .meta{
      display:flex;
      gap: 10px;
      flex-wrap:wrap;
      font-size: 12px;
      color: rgba(255,255,255,.70);
      margin-top: 2px;
    }

    .badge{
      display:inline-block;
      font-size: 12px;
      padding: 3px 10px;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,.18);
      background: rgba(255,255,255,.08);
      color: rgba(255,255,255,.92);
      white-space: nowrap;
    }
    /* Priorité */
    .p0{ background: rgba(120,255,170,.12); border-color: rgba(120,255,170,.25); }
    .p1{ background: rgba(120,255,170,.10); border-color: rgba(120,255,170,.22); }
    .p2{ background: rgba(255,220,120,.10); border-color: rgba(255,220,120,.22); }
    .p3{ background: rgba(255,160,120,.12); border-color: rgba(255,160,120,.25); }
    .p4{ background: rgba(255,120,120,.13); border-color: rgba(255,120,120,.28); }
    .p5{ background: rgba(200,120,255,.14); border-color: rgba(200,120,255,.28); }

    .card-actions{
      margin-top: 10px;
      display:flex;
      gap: 8px;
      flex-wrap:wrap;
    }
    .mini{
      padding: 7px 10px;
      border-radius: 10px;
      min-width: unset;
      font-size: 12px;
    }

    .footer{
      text-align:center;
      color: rgba(255,255,255,.65);
      font-size: 12px;
      margin-top: 14px;
    }
  </style>
</head>

<body>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>
  <div class="blob b4"></div>

  <div class="wrap">

    <div class="topbar">
      <div class="brand">
        <h1>TOMAS HERNANDEZ — Mes tâches</h1>
        <p>Affichage en 3 colonnes </p>
      </div>

      <div class="actions">
        <a class="btn btn-primary" href="ajouter.php">+ Ajouter</a>
      </div>
    </div>

    <div class="board">

      <!-- TODO -->
      <section class="col">
        <div class="col-header">
          <div class="col-title"><span class="dot todo"></span> TODO</div>
          <span class="count"><?= count($groupes['todo']) ?></span>
        </div>

        <div class="cards">
          <?php if (empty($groupes['todo'])): ?>
            <div class="empty">Aucune tâche ici.</div>
          <?php else: ?>
            <?php foreach ($groupes['todo'] as $t): ?>
              <?php
                $prio = (int)($t['priorite'] ?? 0);
                if ($prio < 0) $prio = 0;
                if ($prio > 5) $prio = 5;
                $pClass = 'p'.$prio;
              ?>
              <article class="card">
                <div class="card-top">
                  <p class="title"><?= htmlspecialchars($t['titre']) ?></p>
                  <span class="badge <?= $pClass ?>">P<?= $prio ?></span>
                </div>

                <?php if (!empty($t['description'])): ?>
                  <div class="desc"><?= htmlspecialchars($t['description']) ?></div>
                <?php endif; ?>

                <div class="meta">
                  <span>Créée: <?= htmlspecialchars($t['date_creation']) ?></span>
                  <span>Échéance: <?= !empty($t['date_echeance']) ? htmlspecialchars($t['date_echeance']) : '—' ?></span>
                </div>

                <div class="card-actions">
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=progress">→ progress</a>
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=done">✓ done</a>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>

      <!-- PROGRESS -->
      <section class="col">
        <div class="col-header">
          <div class="col-title"><span class="dot progress"></span> PROGRESS</div>
          <span class="count"><?= count($groupes['progress']) ?></span>
        </div>

        <div class="cards">
          <?php if (empty($groupes['progress'])): ?>
            <div class="empty">Aucune tâche ici.</div>
          <?php else: ?>
            <?php foreach ($groupes['progress'] as $t): ?>
              <?php
                $prio = (int)($t['priorite'] ?? 0);
                if ($prio < 0) $prio = 0;
                if ($prio > 5) $prio = 5;
                $pClass = 'p'.$prio;
              ?>
              <article class="card">
                <div class="card-top">
                  <p class="title"><?= htmlspecialchars($t['titre']) ?></p>
                  <span class="badge <?= $pClass ?>">P<?= $prio ?></span>
                </div>

                <?php if (!empty($t['description'])): ?>
                  <div class="desc"><?= htmlspecialchars($t['description']) ?></div>
                <?php endif; ?>

                <div class="meta">
                  <span>Créée: <?= htmlspecialchars($t['date_creation']) ?></span>
                  <span>Échéance: <?= !empty($t['date_echeance']) ? htmlspecialchars($t['date_echeance']) : '—' ?></span>
                </div>

                <div class="card-actions">
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=todo">← todo</a>
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=done">✓ done</a>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>

      <!-- DONE -->
      <section class="col">
        <div class="col-header">
          <div class="col-title"><span class="dot done"></span> DONE</div>
          <span class="count"><?= count($groupes['done']) ?></span>
        </div>

        <div class="cards">
          <?php if (empty($groupes['done'])): ?>
            <div class="empty">Aucune tâche ici.</div>
          <?php else: ?>
            <?php foreach ($groupes['done'] as $t): ?>
              <?php
                $prio = (int)($t['priorite'] ?? 0);
                if ($prio < 0) $prio = 0;
                if ($prio > 5) $prio = 5;
                $pClass = 'p'.$prio;
              ?>
              <article class="card">
                <div class="card-top">
                  <p class="title"><?= htmlspecialchars($t['titre']) ?></p>
                  <span class="badge <?= $pClass ?>">P<?= $prio ?></span>
                </div>

                <?php if (!empty($t['description'])): ?>
                  <div class="desc"><?= htmlspecialchars($t['description']) ?></div>
                <?php endif; ?>

                <div class="meta">
                  <span>Créée: <?= htmlspecialchars($t['date_creation']) ?></span>
                  <span>Échéance: <?= !empty($t['date_echeance']) ? htmlspecialchars($t['date_echeance']) : '—' ?></span>
                </div>

                <div class="card-actions">
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=progress">← progress</a>
                  <a class="btn mini" href="traitement.php?action=changer_statut&id=<?= (int)$t['id'] ?>&nouveau=todo">↺ todo</a>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>

    </div>

    <div class="footer">
      JOSE TOMAS HERNANDEZ.
    </div>

  </div>
</body>
</html>