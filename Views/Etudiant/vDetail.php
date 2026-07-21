<style>
.card{background:#fff;border-radius:8px;padding:26px 30px;max-width:480px;
      box-shadow:0 1px 6px rgba(0,0,0,.08)}
.card h2{color:#1a237e;margin-bottom:18px}
dl{display:grid;grid-template-columns:130px 1fr;gap:10px;font-size:.9rem}
dt{color:#888;font-weight:600} dd{font-weight:500}
.actions{margin-top:22px;display:flex;gap:8px}
.btn{display:inline-block;padding:6px 16px;border-radius:5px;text-decoration:none;font-size:.83rem;font-weight:600}
.btn-secondary{background:#e8eaf6;color:#1a237e} .btn-warning{background:#ef6c00;color:#fff}
</style>

<div class="card">
    <h2>Étudiant #<?= $etudiant['id'] ?></h2>
    <dl>
        <dt>Nom</dt>     <dd><?= htmlspecialchars($etudiant['Nom']) ?></dd>
        <dt>Prénom</dt>  <dd><?= htmlspecialchars($etudiant['Prenom']) ?></dd>
        <dt>Filière</dt> <dd><?= $etudiant['Filiere'] ?? '—' ?></dd>
    </dl>
    <div class="actions">
        <a href="<?= urlFor('Etudiant','index') ?>" class="btn btn-secondary">← Retour</a>
        <a href="<?= urlFor('Etudiant','modifier',$etudiant['id']) ?>" class="btn btn-warning">Modifier</a>
    </div>
</div>
