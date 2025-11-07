<?php
require_once __DIR__ . '/../config/db.php';

class ExtintoresController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public function index($categoria) {
    $sql = "
      SELECT e.*, 
             u.nombre AS ubicacion_nombre, 
             t.nombre AS tipo_nombre
      FROM extintores e
      LEFT JOIN ubicaciones u ON e.ubicacion_id = u.id
      LEFT JOIN extintor_tipos t ON e.extintor_tipo_id = t.id
      WHERE e.categoria = ?
      ORDER BY e.id DESC
    ";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$categoria]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function store($data) {
    $stmt = $this->pdo->prepare("
      INSERT INTO extintores 
      (item, categoria, ubicacion_id, extintor_tipo_id, recargado, fecha_recarga, fecha_vencimiento, responsable, estado, observaciones, created_at, updated_at)
      VALUES 
      (:item, :categoria, :ubicacion_id, :extintor_tipo_id, :recargado, :fecha_recarga, :fecha_vencimiento, :responsable, :estado, :observaciones, NOW(), NOW())
    ");
    $stmt->execute($data);
    header("Location: ../views/administrativos.php");
    exit;
  }

  public function update($id, $data) {
    $stmt = $this->pdo->prepare("
      UPDATE extintores SET 
        item = :item,
        ubicacion_id = :ubicacion_id,
        extintor_tipo_id = :extintor_tipo_id,
        recargado = :recargado,
        fecha_recarga = :fecha_recarga,
        fecha_vencimiento = :fecha_vencimiento,
        responsable = :responsable,
        estado = :estado,
        observaciones = :observaciones,
        updated_at = NOW()
      WHERE id = :id
    ");
    $data['id'] = $id;
    $stmt->execute($data);
    header("Location: ../views/administrativos.php");
    exit;
  }

  public function destroy($id) {
    $stmt = $this->pdo->prepare("DELETE FROM extintores WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../views/administrativos.php");
    exit;
  }
}

// Control de acciones POST
$controller = new ExtintoresController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'create' || $action === 'update') {
    $recargado = isset($_POST['recargado']) && ($_POST['recargado'] == '1' || strtolower($_POST['recargado']) == 'sí') ? 1 : 0;

    $data = [
      'item' => $_POST['item'] ?? null,
      'categoria' => $_POST['categoria'] ?? null,
      'ubicacion_id' => $_POST['ubicacion_id'] ?? null,
      'extintor_tipo_id' => $_POST['extintor_tipo_id'] ?? null,
      'recargado' => $recargado,
      'fecha_recarga' => $_POST['fecha_recarga'] ?? null,
      'fecha_vencimiento' => $_POST['fecha_vencimiento'] ?? null,
      'responsable' => $_POST['responsable'] ?? null,
      'estado' => $_POST['estado'] ?? null,
      'observaciones' => $_POST['observaciones'] ?? null
    ];

    if ($action === 'create') {
      $controller->store($data);
    } else {
      $controller->update($_POST['id'], $data);
    }
  } elseif ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    if ($id) $controller->destroy($id);
  }
} elseif (isset($_GET['delete'])) {
  $controller->destroy($_GET['delete']);
}
