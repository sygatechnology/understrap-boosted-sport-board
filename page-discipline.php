<?php
/**
 * Template Name: Page Discipline
 * Template pour afficher les détails d'une discipline individuelle
 */

get_header();

// Récupérer l'ID de la discipline depuis l'URL
$discipline_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$discipline_id) {
    ?>
    <div class="wrapper" id="page-wrapper">
        <div class="container section-padding">
            <div class="alert alert-warning">
                <h4>Discipline non trouvée</h4>
                <p>L'identifiant de la discipline est manquant. <a href="<?php echo home_url('/disciplines'); ?>">Retour aux disciplines</a></p>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

// Charger les données de la discipline
$discipline_model = new SYGASB_Discipline_Model();
$discipline = $discipline_model->get_by_id($discipline_id);

if (!$discipline) {
    ?>
    <div class="wrapper" id="page-wrapper">
        <div class="container section-padding">
            <div class="alert alert-danger">
                <h4>Discipline non trouvée</h4>
                <p>Cette discipline n'existe pas ou a été supprimée. <a href="<?php echo home_url('/disciplines'); ?>">Retour aux disciplines</a></p>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

// Récupérer les membres et événements
$members = $discipline_model->get_members($discipline_id);
$member_count = count($members);

// Récupérer les événements liés à cette discipline
global $wpdb;
$events_table = $wpdb->prefix . 'sygasb_events';
$event_disciplines_table = $wpdb->prefix . 'sygasb_event_disciplines';

$upcoming_events = $wpdb->get_results($wpdb->prepare(
    "SELECT e.* FROM $events_table e
     INNER JOIN $event_disciplines_table ed ON e.id = ed.event_id
     WHERE ed.discipline_id = %d 
     AND e.start_date >= NOW()
     AND e.status = 'in_progress'
     ORDER BY e.start_date ASC
     LIMIT 5",
    $discipline_id
));

$past_events = $wpdb->get_results($wpdb->prepare(
    "SELECT e.* FROM $events_table e
     INNER JOIN $event_disciplines_table ed ON e.id = ed.event_id
     WHERE ed.discipline_id = %d 
     AND e.start_date < NOW()
     AND e.status = 'completed'
     ORDER BY e.start_date DESC
     LIMIT 10",
    $discipline_id
));

// Récupérer les horaires
$schedules_table = $wpdb->prefix . 'sygasb_schedules';
$schedules = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM $schedules_table WHERE discipline_id = %d ORDER BY day_of_week, start_time",
    $discipline_id
));

?>

<div class="wrapper" id="page-wrapper">
    <div class="container section-padding">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo home_url('/disciplines'); ?>">Disciplines</a></li>
                <li class="breadcrumb-item active"><?php echo esc_html($discipline->name); ?></li>
            </ol>
        </nav>
        
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                
                <!-- Image de la discipline -->
                <?php if (!empty($discipline->image_url)): ?>
                    <img src="<?php echo esc_url($discipline->image_url); ?>" 
                         class="img-fluid rounded mb-4" 
                         alt="<?php echo esc_attr($discipline->name); ?>">
                <?php endif; ?>
                
                <!-- Titre -->
                <h1 class="mb-4"><?php echo esc_html($discipline->name); ?></h1>
                
                <!-- Description -->
                <div class="discipline-description mb-5">
                    <?php echo wp_kses_post($discipline->description); ?>
                </div>
                
                <!-- Horaires et lieux -->
                <section class="mb-5">
                    <h2 class="h3 mb-3"><i class="bi bi-clock text-primary"></i> Horaires et lieux</h2>
                    <?php if ($schedules): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Jour</th>
                                        <th>Horaire</th>
                                        <th>Lieu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $days = array(
                                        1 => 'Lundi',
                                        2 => 'Mardi',
                                        3 => 'Mercredi',
                                        4 => 'Jeudi',
                                        5 => 'Vendredi',
                                        6 => 'Samedi',
                                        7 => 'Dimanche'
                                    );
                                    foreach ($schedules as $schedule):
                                    ?>
                                        <tr>
                                            <td><strong><?php echo $days[$schedule->day_of_week]; ?></strong></td>
                                            <td>
                                                <?php 
                                                echo date('H:i', strtotime($schedule->start_time)) . ' - ';
                                                echo date('H:i', strtotime($schedule->end_time));
                                                ?>
                                            </td>
                                            <td><?php echo esc_html($schedule->location); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <p class="mb-0">Horaires à définir. Contactez-nous pour plus d'informations.</p>
                        </div>
                    <?php endif; ?>
                </section>
                
                <!-- Prochains événements -->
                <?php if ($upcoming_events): ?>
                <section class="mb-5">
                    <h2 class="h3 mb-3"><i class="bi bi-calendar-event text-primary"></i> Prochains événements</h2>
                    <div class="list-group">
                        <?php foreach ($upcoming_events as $event): ?>
                            <a href="<?php echo home_url('/evenement?id=' . $event->id); ?>" 
                               class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?php echo esc_html($event->title); ?></h5>
                                    <small class="text-muted">
                                        <?php echo date_i18n('j F Y', strtotime($event->start_date)); ?>
                                    </small>
                                </div>
                                <p class="mb-1"><?php echo wp_trim_words($event->description, 20); ?></p>
                                <small><i class="bi bi-geo-alt"></i> <?php echo esc_html($event->location); ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Événements passés -->
                <?php if ($past_events): ?>
                <section class="mb-5">
                    <h2 class="h3 mb-3"><i class="bi bi-archive text-primary"></i> Événements passés</h2>
                    <div class="row">
                        <?php foreach ($past_events as $event): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <?php if (!empty($event->ded_image_url)): ?>
                                        <img src="<?php echo esc_url($event->ded_image_url); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo esc_attr($event->title); ?>"
                                             style="height: 150px; object-fit: cover;">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo esc_html($event->title); ?></h5>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> 
                                                <?php echo date_i18n('j F Y', strtotime($event->start_date)); ?>
                                            </small>
                                        </p>
                                        <a href="<?php echo home_url('/evenement?id=' . $event->id); ?>" 
                                           class="btn btn-sm btn-outline-primary">Voir les détails</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>
                
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Carte informations -->
                <div class="card mb-4 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h3 class="h5 mb-0">Informations</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3">
                                <i class="bi bi-people-fill text-primary"></i>
                                <strong class="ms-2"><?php echo $member_count; ?></strong> 
                                membre<?php echo $member_count > 1 ? 's' : ''; ?> inscrit<?php echo $member_count > 1 ? 's' : ''; ?>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-currency-euro text-primary"></i>
                                <strong class="ms-2"><?php echo SYGASB_Helpers::format_currency($discipline->monthly_fee); ?></strong> 
                                /mois
                            </li>
                            <?php if (!empty($discipline->responsible)): ?>
                            <li class="mb-3">
                                <i class="bi bi-person-badge text-primary"></i>
                                <strong class="ms-2">Responsable:</strong><br>
                                <span class="ms-4"><?php echo esc_html($discipline->responsible); ?></span>
                            </li>
                            <?php endif; ?>
                            <li class="mb-0">
                                <i class="bi bi-check-circle text-primary"></i>
                                <strong class="ms-2">Statut:</strong>
                                <span class="badge bg-success ms-2">Active</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Bouton inscription -->
                <div class="card mb-4 bg-light">
                    <div class="card-body text-center">
                        <h4 class="h5 mb-3">Rejoignez-nous !</h4>
                        <p class="mb-3">Intéressé par cette discipline ?</p>
                        <a href="<?php echo home_url('/nous-rejoindre'); ?>" 
                           class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-person-plus"></i> S'inscrire
                        </a>
                        <a href="<?php echo home_url('/contact'); ?>" 
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-envelope"></i> Poser une question
                        </a>
                    </div>
                </div>
                
                <!-- Disciplines similaires -->
                <?php
                $similar_disciplines = $discipline_model->get_all(array(
                    'status' => 'active',
                    'limit' => 3,
                    'exclude' => $discipline_id
                ));
                
                if ($similar_disciplines):
                ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="h5 mb-0">Autres disciplines</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($similar_disciplines as $similar): ?>
                            <a href="<?php echo home_url('/discipline?id=' . $similar->id); ?>" 
                               class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo esc_html($similar->name); ?></h6>
                                    <small><?php echo SYGASB_Helpers::format_currency($similar->monthly_fee); ?>/mois</small>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
            </div>
        </div>
        
    </div>
</div>

<?php
get_footer();
