<?php
/**
 * Template Name: Page Événement
 * Template pour afficher les détails d'un événement individuel
 */

get_header();

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$event_id) {
    ?>
    <div class="wrapper" id="page-wrapper">
        <div class="container section-padding">
            <div class="alert alert-warning">
                <h4>Événement non trouvé</h4>
                <p><a href="<?php echo home_url('/evenements'); ?>">Retour aux événements</a></p>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

$event_model = new SYGASB_Event_Model();
$event = $event_model->get_with_relations($event_id);

if (!$event) {
    ?>
    <div class="wrapper" id="page-wrapper">
        <div class="container section-padding">
            <div class="alert alert-danger">
                <h4>Événement non trouvé</h4>
                <p><a href="<?php echo home_url('/evenements'); ?>">Retour aux événements</a></p>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    exit;
}

$status_labels = array(
    'in_progress' => array('label' => 'En cours', 'class' => 'info'),
    'completed' => array('label' => 'Effectué', 'class' => 'success'),
    'cancelled' => array('label' => 'Annulé', 'class' => 'danger')
);
$status_info = $status_labels[$event->status] ?? array('label' => $event->status, 'class' => 'secondary');

?>

<div class="wrapper" id="page-wrapper">
    <div class="container section-padding">
        
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo home_url('/evenements'); ?>">Événements</a></li>
                <li class="breadcrumb-item active"><?php echo esc_html($event->title); ?></li>
            </ol>
        </nav>
        
        <!-- Image DED en pleine largeur -->
        <?php if (!empty($event->ded_image_url)): ?>
            <div class="mb-4">
                <img src="<?php echo esc_url($event->ded_image_url); ?>" 
                     class="img-fluid rounded w-100" 
                     alt="<?php echo esc_attr($event->title); ?>"
                     style="max-height: 400px; object-fit: cover;">
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-lg-8">
                
                <!-- Titre et statut -->
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <h1 class="mb-0"><?php echo esc_html($event->title); ?></h1>
                    <span class="badge bg-<?php echo $status_info['class']; ?> ms-3">
                        <?php echo $status_info['label']; ?>
                    </span>
                </div>
                
                <!-- Informations clés -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event text-primary" style="font-size: 1.5rem;"></i>
                            <div class="ms-3">
                                <small class="text-muted d-block">Date de début</small>
                                <strong><?php echo SYGASB_Helpers::format_datetime($event->start_date); ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php if ($event->end_date): ?>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-check text-primary" style="font-size: 1.5rem;"></i>
                            <div class="ms-3">
                                <small class="text-muted d-block">Date de fin</small>
                                <strong><?php echo SYGASB_Helpers::format_datetime($event->end_date); ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-geo-alt text-primary" style="font-size: 1.5rem;"></i>
                            <div class="ms-3">
                                <small class="text-muted d-block">Lieu</small>
                                <strong><?php echo esc_html($event->location); ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($event->event_holder)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-badge text-primary" style="font-size: 1.5rem;"></i>
                            <div class="ms-3">
                                <small class="text-muted d-block">Porteur</small>
                                <strong><?php echo esc_html($event->event_holder); ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Description -->
                <section class="mb-5">
                    <h2 class="h3 mb-3">Description</h2>
                    <div class="event-description">
                        <?php echo wp_kses_post($event->description); ?>
                    </div>
                </section>
                
                <!-- Disciplines participantes -->
                <?php if (!empty($event->disciplines)): ?>
                <section class="mb-5">
                    <h2 class="h3 mb-3">Disciplines participantes</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($event->disciplines as $disc): ?>
                            <a href="<?php echo home_url('/discipline?id=' . $disc->discipline_id); ?>" 
                               class="badge bg-primary text-decoration-none" 
                               style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <?php echo esc_html($disc->discipline_name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php else: ?>
                <section class="mb-5">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Événement de l'association</strong> - Ouvert à toutes les disciplines
                    </div>
                </section>
                <?php endif; ?>
                
                <!-- Sponsoring -->
                <?php if (!empty($event->sponsoring)): ?>
                <section class="mb-5">
                    <h2 class="h3 mb-3">Sponsoring & Partenaires</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Sponsor</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($event->sponsoring as $sp): ?>
                                    <tr>
                                        <td><?php echo SYGASB_Helpers::format_date($sp->sponsor_date); ?></td>
                                        <td><strong><?php echo esc_html($sp->sponsor); ?></strong></td>
                                        <td><?php echo esc_html($sp->description); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
                <?php endif; ?>
                
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Carte inscription -->
                <?php if ($event->registration_required && $event->status === 'in_progress'): ?>
                <div class="card mb-4 border-primary">
                    <div class="card-body text-center bg-light">
                        <i class="bi bi-exclamation-circle text-primary" style="font-size: 2.5rem;"></i>
                        <h4 class="h5 mt-3 mb-3">Inscription obligatoire</h4>
                        <p class="mb-3">Cet événement nécessite une inscription préalable.</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary w-100">
                            <i class="bi bi-pencil-square"></i> S'inscrire
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Informations pratiques -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="h5 mb-0">Informations pratiques</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <?php if ($event->budget > 0): ?>
                            <li class="mb-2">
                                <i class="bi bi-cash text-primary"></i>
                                <strong class="ms-2">Budget:</strong><br>
                                <span class="ms-4"><?php echo SYGASB_Helpers::format_currency($event->budget); ?></span>
                            </li>
                            <?php endif; ?>
                            <li class="mb-2">
                                <i class="bi bi-calendar-plus text-primary"></i>
                                <strong class="ms-2">Créé le:</strong><br>
                                <span class="ms-4"><?php echo date_i18n('j F Y', strtotime($event->created_at)); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Contact -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="h5 mb-3">Questions ?</h4>
                        <p>Besoin d'informations complémentaires sur cet événement ?</p>
                        <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline-primary w-100">
                            <i class="bi bi-envelope"></i> Nous contacter
                        </a>
                    </div>
                </div>
                
                <!-- Autres événements -->
                <?php
                global $wpdb;
                $events_table = $wpdb->prefix . 'sygasb_events';
                $other_events = $wpdb->get_results($wpdb->prepare(
                    "SELECT * FROM $events_table 
                     WHERE id != %d 
                     AND start_date >= NOW() 
                     AND status = 'in_progress'
                     ORDER BY start_date ASC 
                     LIMIT 3",
                    $event_id
                ));
                
                if ($other_events):
                ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="h5 mb-0">Autres événements</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($other_events as $other): ?>
                            <a href="<?php echo home_url('/evenement?id=' . $other->id); ?>" 
                               class="list-group-item list-group-item-action">
                                <h6 class="mb-1"><?php echo esc_html($other->title); ?></h6>
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    <?php echo date_i18n('j F Y', strtotime($other->start_date)); ?>
                                </small>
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
