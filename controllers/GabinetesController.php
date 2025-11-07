<?php
require_once __DIR__ . '/../config/db.php';

class GabinetesController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  /** Mostrar todos los gabinetes */
  public function index() {
    $sql = "
      SELECT g.*, 
             u.nombre AS ubicacion_nombre, 
             t.nombre AS tipo_nombre
      FROM gabinetes g
      LEFT JOIN ubicaciones u ON g.ubicacion_id = u.id
      LEFT JOIN extintor_tipos t ON g.extintor_tipo_id = t.id
      ORDER BY g.id DESC
    ";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /** Crear nuevo gabinete */
  public function store($data) {
    $stmt = $this->pdo->prepare("
      INSERT INTO gabinetes 
      (item, ubicacion_id, extintor_tipo_id, recargado, fecha_vencimiento, estado, empresa, observaciones, created_at, updated_at)
      VALUES 
      (:item, :ubicacion_id, :extintor_tipo_id, :recargado, :fecha_vencimiento, :estado, :empresa, :observaciones, NOW(), NOW())
    ");
    $stmt->execute([
      ':item' => $data['item'],
      ':ubicacion_id' => $data['ubicacion_id'],
      ':extintor_tipo_id' => !empty($data['extintor_tipo_id']) ? $data['extintor_tipo_id'] : null,
      ':recargado' => $data['recargado'],
      ':fecha_vencimiento' => $data['fecha_vencimiento'],
      ':estado' => $data['estado'],
      ':empresa' => $data['empresa'],
      ':observaciones' => $data['observaciones']
    ]);
    header("Location: ../views/gabinetes.php");
    exit;
  }

  /** Actualizar un gabinete existente */
  public function update($id, $data) {
    $stmt = $this->pdo->prepare("
      UPDATE gabinetes SET 
        item = :item,
        ubicacion_id = :ubicacion_id,
        extintor_tipo_id = :extintor_tipo_id,
        recargado = :recargado,
        fecha_vencimiento = :fecha_vencimiento,
        estado = :estado,
        empresa = :empresa,
        observaciones = :observaciones,
        updated_at = NOW()
      WHERE id = :id
    ");
    $stmt->execute([
      ':id' => $id,
      ':item' => $data['item'],
      ':ubicacion_id' => $data['ubicacion_id'],
      ':extintor_tipo_id' => !empty($data['extintor_tipo_id']) ? $data['extintor_tipo_id'] : null,
      ':recargado' => $data['recargado'],
      ':fecha_vencimiento' => $data['fecha_vencimiento'],
      ':estado' => $data['estado'],
      ':empresa' => $data['empresa'],
      ':observaciones' => $data['observaciones']
    ]);
    header("Location: ../views/gabinetes.php");
    exit;
  }

  /** Eliminar gabinete */
  public function destroy($id) {
    $stmt = $this->pdo->prepare("DELETE FROM gabinetes WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../views/gabinetes.php");
    exit;
  }
}

/* --------------------------
   BLOQUE DE EJECUCIÓN CRUD
-------------------------- */
$controller = new GabinetesController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  $data = [
    'item' => $_POST['item'] ?? null,
    'ubicacion_id' => $_POST['ubicacion_id'] ?? null,
    'extintor_tipo_id' => $_POST['extintor_tipo_id'] ?? null,
    'recargado' => isset($_POST['recargado']) && ($_POST['recargado'] == '1' || strtolower($_POST['recargado']) == 'sí') ? 1 : 0,
    'fecha_vencimiento' => $_POST['fecha_vencimiento'] ?? null,
    'estado' => $_POST['estado'] ?? null,
    'empresa' => $_POST['empresa'] ?? null,
    'observaciones' => $_POST['observaciones'] ?? null
  ];

  if ($action === 'store') {
    $controller->store($data);
  } elseif ($action === 'update') {
    $id = $_POST['id'] ?? null;
    if ($id) $controller->update($id, $data);
  } elseif ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    if ($id) $controller->destroy($id);
  }
}
?>
