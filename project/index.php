<?php

require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/Models/TimModel.php';
require_once __DIR__ . '/Models/GameModel.php';
require_once __DIR__ . '/Models/PemainModel.php';
require_once __DIR__ . '/Models/PertandinganModel.php';

require_once __DIR__ . '/ViewModels/TimViewModel.php';
require_once __DIR__ . '/ViewModels/GameViewModel.php';
require_once __DIR__ . '/ViewModels/PemainViewModel.php';
require_once __DIR__ . '/ViewModels/PertandinganViewModel.php';

$database = new Database();
$db = $database->getConnection();

$entity = $_GET['entity'] ?? 'tim';
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

$timModel = new TimModel($db);
$gameModel = new GameModel($db);
$pemainModel = new PemainModel($db);
$pertandinganModel = new PertandinganModel($db);

switch ($entity) {
    case 'game':
        $vm = new GameViewModel($gameModel);
        break;
    case 'pemain':
        $vm = new PemainViewModel($pemainModel, $timModel);
        break;
    case 'pertandingan':
        $vm = new PertandinganViewModel($pertandinganModel, $timModel, $gameModel);
        break;
    case 'tim':
    default:
        $entity = 'tim';
        $vm = new TimViewModel($timModel);
        break;
}

switch ($action) {
    case 'add':
        echo $vm->renderForm();
        break;
    case 'edit':
        echo $vm->renderForm($id);
        break;
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vm->store($_POST);
        }
        header("Location: index.php?entity={$entity}");
        exit;
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $vm->update($id, $_POST);
        }
        header("Location: index.php?entity={$entity}");
        exit;
    case 'delete':
        if ($id) {
            $vm->delete($id);
        }
        header("Location: index.php?entity={$entity}");
        exit;
    case 'list':
    default:
        echo $vm->renderList();
        break;
}