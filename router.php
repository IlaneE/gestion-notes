<?php
/**
 * Router - Système de routage pour l'application de gestion de notes
 * 
 * Ce fichier gère le routage des URL vers les contrôleurs appropriés
 * et centralise la logique de navigation de l'application.
 */

class Router {
    private $routes = [];
    private $noteController;
    
    public function __construct() {
        // Initialiser le contrôleur
        require_once __DIR__ . '/controllers/noteController.php';
        require_once __DIR__ . '/models/noteModel.php';
        
        $this->noteController = new NoteController();
        
        // Définir les routes de l'application
        $this->defineRoutes();
    }
    
    /**
     * Définition des routes de l'application
     */
    private function defineRoutes() {
        // Route GET - Page d'accueil (liste des notes)
        $this->addRoute('GET', '/', [$this->noteController, 'index']);
        $this->addRoute('GET', '/index', [$this->noteController, 'index']);
        
        // Route GET - Formulaire de création
        $this->addRoute('GET', '/create', [$this->noteController, 'create']);
        
        // Route POST - Enregistrement d'une nouvelle note
        $this->addRoute('POST', '/store', [$this->noteController, 'store']);
        
        // Route GET - Formulaire d'édition
        $this->addRoute('GET', '/edit/:id', [$this->noteController, 'edit']);
        
        // Route POST - Mise à jour d'une note
        $this->addRoute('POST', '/update', [$this->noteController, 'update']);
        
        // Route POST/GET - Suppression d'une note
        $this->addRoute('GET', '/delete/:id', [$this->noteController, 'delete']);
        $this->addRoute('POST', '/delete', [$this->noteController, 'delete']);
        
        // Route GET - Recherche
        $this->addRoute('GET', '/search', [$this->noteController, 'search']);
    }
    
    /**
     * Ajouter une route
     * 
     * @param string $method Méthode HTTP (GET, POST, etc.)
     * @param string $path Chemin de la route
     * @param callable $handler Fonction ou méthode à appeler
     */
    private function addRoute($method, $path, $handler) {
        $this->routes[$method][$path] = $handler;
    }
    
    /**
     * Dispatcher - Traiter la requête actuelle
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Priorité au paramètre route (GET ou POST)
        $route = $_GET['route'] ?? $_POST['route'] ?? null;
        
        if ($route) {
            $path = '/' . trim($route, '/');
            
            // Pour les routes avec ID (edit, delete)
            if (isset($_GET['id']) || isset($_POST['id'])) {
                $id = $_GET['id'] ?? $_POST['id'];
                $path = $path . '/' . $id;
            }
        } else {
            $path = $this->getCurrentPath();
        }
        
        // Log de debug pour le développement
        error_log("Router: $method $path");
        
        try {
            // Chercher une route exacte
            if (isset($this->routes[$method][$path])) {
                return $this->callHandler($this->routes[$method][$path]);
            }
            
            // Chercher une route avec paramètres
            foreach ($this->routes[$method] ?? [] as $routePath => $handler) {
                $params = $this->matchRoute($routePath, $path);
                if ($params !== false) {
                    return $this->callHandler($handler, $params);
                }
            }
            
            // Gestion de la compatibilité avec l'ancien système (action=...)
            if (isset($_GET['action']) || isset($_POST['action'])) {
                return $this->handleLegacyAction();
            }
            
            // Route par défaut
            return $this->callHandler($this->routes['GET']['/']);
            
        } catch (Exception $e) {
            error_log('Erreur dans le routeur: ' . $e->getMessage());
            $this->handleError('Une erreur est survenue. Veuillez réessayer.');
        }
    }
    
    /**
     * Obtenir le chemin actuel de la requête
     */
    private function getCurrentPath() {
        $requestUri = $_SERVER['REQUEST_URI'];
        $path = parse_url($requestUri, PHP_URL_PATH);
        
        // Pour le serveur PHP intégré, gérer les routes directement
        if (isset($_GET['route'])) {
            $path = '/' . trim($_GET['route'], '/');
        } else {
            // Supprimer le nom du fichier si présent
            $path = str_replace('/index.php', '', $path);
        }
        
        // Normaliser le chemin
        if (empty($path) || $path === '/') {
            return '/';
        }
        
        return rtrim($path, '/');
    }
    
    /**
     * Vérifier si une route correspond et extraire les paramètres
     */
    private function matchRoute($routePath, $actualPath) {
        // Convertir les paramètres de route (:id) en regex
        $pattern = preg_replace('/:([\w]+)/', '([\w\d\-_]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';
        
        if (preg_match($pattern, $actualPath, $matches)) {
            array_shift($matches); // Supprimer le match complet
            return $matches;
        }
        
        return false;
    }
    
    /**
     * Appeler le gestionnaire de route
     */
    private function callHandler($handler, $params = []) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }
        
        if (is_array($handler) && count($handler) === 2) {
            [$controller, $method] = $handler;
            
            if (method_exists($controller, $method)) {
                return call_user_func_array([$controller, $method], $params);
            }
        }
        
        throw new Exception("Handler de route invalide");
    }
    
    /**
     * Gestion de compatibilité avec l'ancien système
     */
    private function handleLegacyAction() {
        $action = $_GET['action'] ?? $_POST['action'] ?? 'index';
        $id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
        
        switch ($action) {
            case 'index':
            default:
                return $this->noteController->index();
                
            case 'create':
                return $this->noteController->create();
                
            case 'store':
                return $this->noteController->store();
                
            case 'edit':
                if ($id > 0) {
                    return $this->noteController->edit($id);
                } else {
                    return $this->redirect('/');
                }
                
            case 'update':
                return $this->noteController->update();
                
            case 'delete':
                if ($id > 0) {
                    return $this->noteController->delete($id);
                } else {
                    return $this->redirect('/');
                }
                
            case 'search':
                return $this->noteController->search();
        }
    }
    
    /**
     * Gestion des erreurs
     */
    private function handleError($message) {
        session_start();
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = 'error';
        $this->redirect('/');
    }
    
    /**
     * Redirection
     */
    private function redirect($path) {
        $baseUrl = $this->getBaseUrl();
        header("Location: $baseUrl$path");
        exit;
    }
    
    /**
     * Obtenir l'URL de base de l'application
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        
        return "$protocol://$host$scriptName";
    }
    
    /**
     * Générer une URL à partir d'une route
     */
    public static function url($path, $params = []) {
        $baseUrl = self::getStaticBaseUrl();
        
        // Remplacer les paramètres dans le chemin
        foreach ($params as $key => $value) {
            $path = str_replace(":$key", $value, $path);
        }
        
        return "$baseUrl$path";
    }
    
    /**
     * Version statique pour générer l'URL de base
     */
    private static function getStaticBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        
        return "$protocol://$host$scriptName";
    }
    
    /**
     * Vérifier si une route existe
     */
    public function routeExists($method, $path) {
        return isset($this->routes[$method][$path]);
    }
    
    /**
     * Obtenir toutes les routes (utile pour le debugging)
     */
    public function getRoutes() {
        return $this->routes;
    }
}
?>