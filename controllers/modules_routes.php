<?php
// controllers/modules_routes.php
// Routes additionnelles pour les modules créés. Inclure depuis controllers/Router.php

$action = $_GET['action'] ?? $_POST['action'] ?? null;
switch ($action) {
    case 'new_quote':
        // attend que $db (PDO) soit disponible dans le scope du Router
        $controller = new SalesController($db);
        $controller->newQuoteForm();
        exit;
    case 'create_quote':
        $controller = new SalesController($db);
        $controller->createQuote($_POST);
        exit;
    case 'bank_import':
        // upload attendu en 'file'
        if (!empty($_FILES['file']) && $_FILES['file']['error'] == 0) {
            $tmp = $_FILES['file']['tmp_name'];
            $importer = new BankStatementImporter($db);
            $res = $importer->importPdf($tmp);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            exit;
        }
        break;
    default:
        // noop
}
