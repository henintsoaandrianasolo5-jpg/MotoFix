<?php
// ROUTES //

$controllers = [
    'homeController',
    'produit/produitController',
    'serviceController',
    'panier/panierController',
    'profil/profilController',
    'profil/modifierController',
    'auth/deconnexionController',
    'auth/connexionController',
    'auth/inscriptionController',
    'blogController',
    'blogdetailController',
    'getBlogArticles',
    'contactController',
    'aproposController',
    'livraisonController',
    'commande/commandeController',
    'commande/commandeSuccessController',
    'commande/mesCommandesController',
    'commande/mesCommandesDetailController',
    'chat/chatController',
    'chat/chatSendController',
    'avis/avisController',
    'avis/avisCreateController',
];

$adminControllers = [
    'dashboardAdminController',
    'adminProduitsController',
    'adminProduitsNewController',
    'adminProduitsCreateController',
    'adminProduitsEditController',
    'adminProduitsUpdateController',
    'adminProduitsDeleteController',
    'adminCommandesController',
    'adminCommandesDetailController',
    'adminCommandesUpdateStatutController',
    'adminRdvController',
    'adminRdvDetailController',
    'adminRdvUpdateStatutController',
    'adminRdvDeleteController',
    'adminClientsController',
    'adminClientsDetailController',
    'adminClientsEditController',
    'adminClientsUpdateController',
    'adminClientsDeleteController',
    'adminChatController',
    'adminChatDetailController',
    'adminChatSendController',
    'adminAvisController',
    'adminAvisUpdateController',
    'adminAvisDeleteController',
    'adminSettingsController',
    'adminSettingsUpdateController',
    'adminCategoriesController',
    'adminCategoriesCreateController',
    'adminCategoriesDeleteController',
    'adminBlogDeleteController',
    'adminBlogUpdateController',
    'adminBlogEditController',
    'adminBlogCreateController',
    'adminBlogNewController',
    'adminBlogController',
];

foreach ($controllers as $controller) {
    require_once ROOT . "/app/controllers/{$controller}.php";
}

foreach ($adminControllers as $controller) {
    require_once ROOT . "/app/controllers/Admin/{$controller}.php";
}

$url = isset($_GET['url']) ? trim($_GET['url']) : '';

if ($url === '' || $url === 'accueil') {
    homeController();

} elseif ($url === 'produits') {
    produitsController();

} elseif ($url === 'produit') {
    produitDetailController();

} elseif ($url === 'services') {
    servicesController();

} elseif ($url === 'reservation') {
    reservationController();

} elseif ($url === 'panier') {
    panierController();

} elseif ($url === 'commande') {
    commandeController();

} elseif ($url === 'commande/success') {
    commandeSuccessController();

} elseif ($url === 'mes-commandes') {
    mesCommandesController();

} elseif ($url === 'mes-commandes/detail') {
    mesCommandesDetailController();

} elseif ($url === 'avis') {
    avisController();

} elseif ($url === 'avis/create') {
    avisCreateController();

} elseif ($url === 'chat') {
    chatController();

} elseif ($url === 'chat/send') {
    chatSendController();

} elseif ($url === 'connexion') {
    connexionController();

} elseif ($url === 'inscription') {
    inscriptionController();

} elseif ($url === 'profil') {
    profilController();

} elseif ($url === 'modifier') {
    modifierController();

} elseif ($url === 'deconnexion') {
    deconnexionController();

} elseif ($url === 'blog') {
    blogController();

} elseif ($url === 'blog-detail') {
    blogdetailController();

} elseif ($url === 'contact') {
    contactController();

} elseif ($url === 'a-propos') {
    aproposController();

} elseif ($url === 'livraison') {
    livraisonController();

} elseif ($url === 'dashboard-admin' || $url === 'admin/dashboard') {
    dashboardAdminController();

} elseif ($url === 'admin-produits' || $url === 'admin/produits') {
    adminProduitsController();

} elseif ($url === 'admin/produits/new') {
    adminProduitsNewController();

} elseif ($url === 'admin-produits-create' || $url === 'admin/produits/create') {
    adminProduitsCreateController();

} elseif ($url === 'admin/produits/edit') {
    adminProduitsEditController();

} elseif ($url === 'admin/produits/update') {
    adminProduitsUpdateController();

} elseif ($url === 'admin/produits/delete') {
    adminProduitsDeleteController();

} elseif ($url === 'admin-commandes' || $url === 'admin/commandes') {
    adminCommandesController();

} elseif ($url === 'admin-commandes-detail' || $url === 'admin/commandes/detail') {
    adminCommandesDetailController();

} elseif ($url === 'admin-commandes-update-statut' || $url === 'admin/commandes/update-statut') {
    adminCommandesUpdateStatutController();

} elseif ($url === 'admin-rdv' || $url === 'admin/rdv') {
    adminRdvController();

} elseif ($url === 'admin/rdv/detail') {
    adminRdvDetailController();

} elseif ($url === 'admin/rdv/update-statut') {
    adminRdvUpdateStatutController();

} elseif ($url === 'admin/rdv/delete') {
    adminRdvDeleteController();

} elseif ($url === 'admin-clients' || $url === 'admin/clients') {
    adminClientsController();

} elseif ($url === 'admin/clients/detail') {
    adminClientsDetailController();

} elseif ($url === 'admin/clients/edit') {
    adminClientsEditController();

} elseif ($url === 'admin/clients/update') {
    adminClientsUpdateController();

} elseif ($url === 'admin/clients/delete') {
    adminClientsDeleteController();

} elseif ($url === 'admin/chat') {
    adminChatController();

} elseif ($url === 'admin/chat/detail') {
    adminChatDetailController();

} elseif ($url === 'admin/chat/send') {
    adminChatSendController();

} elseif ($url === 'admin/blog') {
    adminBlogController();

} elseif ($url === 'admin/blog/new') {
    adminBlogNewController();

} elseif ($url === 'admin/blog/create') {
    adminBlogCreateController();

} elseif ($url === 'admin/blog/edit') {
    adminBlogEditController();

} elseif ($url === 'admin/blog/update') {
    adminBlogUpdateController();

} elseif ($url === 'admin/blog/delete') {
    adminBlogDeleteController();

} elseif ($url === 'admin/avis') {
    adminAvisController();

} elseif ($url === 'admin/avis/update') {
    adminAvisUpdateController();

} elseif ($url === 'admin/avis/delete') {
    adminAvisDeleteController();

} elseif ($url === 'admin/settings') {
    adminSettingsController();

} elseif ($url === 'admin/categories') {
    adminCategoriesController();

} elseif ($url === 'admin/categories/create') {
    adminCategoriesCreateController();

} elseif ($url === 'admin/categories/delete') {
    adminCategoriesDeleteController();

} elseif ($url === 'admin/settings/update') {
    adminSettingsUpdateController();

} else {
    http_response_code(404);
    echo 'PAGE NOT FOUND';
}
