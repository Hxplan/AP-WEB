<section class="content admin-dashboard">
    <div class="admin-topbar">
        <div>
            <h2><i class="uil uil-apps"></i> Dashboard</h2>
            <p class="admin-bienvenue">Bienvenue <strong><?php echo $_SESSION['login_admin']; ?></strong></p>
        </div>
        
        <?php if (isset($GLOBALS['heroku_notice'])) { ?>
            <div class="message message-info" style="padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #3498db; background:rgba(52, 152, 219, 0.1); color:#fff; width: 100%; grid-column: 1 / -1;">
                <?php echo $GLOBALS['heroku_notice']; ?>
            </div>
        <?php } ?>
        <a href="index.php?controleur=Admin&action=seDeconnecter" class="admin-logout">
            <i class="uil uil-signout"></i> Déconnexion
        </a>
    </div>

    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-icon"><i class="uil uil-box"></i></div>
            <div class="admin-stat-data">
                <strong><?php echo $nbProduits; ?></strong>
                <span>Produits</span>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon"><i class="uil uil-list-ul"></i></div>
            <div class="admin-stat-data">
                <strong><?php echo $nbCategories; ?></strong>
                <span>Catégories</span>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon"><i class="uil uil-eye"></i></div>
            <div class="admin-stat-data">
                <strong><?php echo $visitesToday; ?></strong>
                <span>Visites aujourd'hui</span>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon"><i class="uil uil-users-alt"></i></div>
            <div class="admin-stat-data">
                <strong><?php echo $visiteursUniques; ?></strong>
                <span>Visiteurs uniques</span>
            </div>
        </div>
    </div>

    <!-- Visitor Chart -->
    <div class="admin-chart-section">
        <h3><i class="uil uil-graph-bar"></i> Visites des 7 derniers jours</h3>
        <div class="admin-chart">
            <?php
            // Get max for scaling
            $maxVisites = 1;
            foreach ($visitesParJour as $v) {
                if ($v->nb > $maxVisites) $maxVisites = $v->nb;
            }

            // Build 7-day array with zeros for missing days
            $jours = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $jours[$date] = 0;
            }
            foreach ($visitesParJour as $v) {
                if (isset($jours[$v->jour])) {
                    $jours[$v->jour] = $v->nb;
                }
            }
            foreach ($jours as $date => $nb) {
                $pct = $maxVisites > 0 ? round(($nb / $maxVisites) * 100) : 0;
                $dayName = date('D', strtotime($date));
                $dayNames = ['Mon'=>'Lun','Tue'=>'Mar','Wed'=>'Mer','Thu'=>'Jeu','Fri'=>'Ven','Sat'=>'Sam','Sun'=>'Dim'];
                $dayLabel = isset($dayNames[$dayName]) ? $dayNames[$dayName] : $dayName;
            ?>
            <div class="admin-chart-bar-wrapper">
                <span class="admin-chart-value"><?php echo $nb; ?></span>
                <div class="admin-chart-bar">
                    <div class="admin-chart-fill" style="height:<?php echo max(4, $pct); ?>%"></div>
                </div>
                <span class="admin-chart-label"><?php echo $dayLabel; ?></span>
            </div>
            <?php } ?>
        </div>
        <p class="admin-chart-total">Total : <strong><?php echo $visitesTotal; ?></strong> visites</p>
    </div>

    <div class="admin-grid">
        <a href="index.php?controleur=Admin&action=afficherGestionProduits" class="admin-card">
            <div class="admin-card-icon"><i class="uil uil-box"></i></div>
            <div class="admin-card-body">
                <h3>Gestion des produits</h3>
                <p>Ajouter, modifier ou supprimer des produits</p>
            </div>
            <i class="uil uil-arrow-right admin-card-arrow"></i>
        </a>
        <a href="index.php?controleur=Admin&action=afficherGestionCategories" class="admin-card">
            <div class="admin-card-icon"><i class="uil uil-list-ul"></i></div>
            <div class="admin-card-body">
                <h3>Gestion des catégories</h3>
                <p>Organiser les catégories de la boutique</p>
            </div>
            <i class="uil uil-arrow-right admin-card-arrow"></i>
        </a>
    </div>

    <div class="admin-overview">
        <h3><i class="uil uil-chart"></i> Aperçu des catégories</h3>
        <div class="admin-cat-list">
            <?php foreach ($lesCategories as $cat) {
                $prodsByCat = $produitsParCategorie[$cat->libelle];
                $count = count($prodsByCat);
                $pct = $nbProduits > 0 ? round(($count / $nbProduits) * 100) : 0;
            ?>
            <div class="admin-cat-row">
                <span class="admin-cat-name"><?php echo $cat->libelle; ?></span>
                <div class="admin-cat-bar">
                    <div class="admin-cat-fill" style="width:<?php echo $pct; ?>%"></div>
                </div>
                <span class="admin-cat-count"><?php echo $count; ?></span>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
