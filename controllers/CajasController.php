<?php
require_once __DIR__ . '/../config/db.php';

class CajasController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  /** Mostrar todas las cajas */
  public function index() {
    $sql = "
      SELECT c.*, u.nombre AS ubicacion_nombre
      FROM cajas_contra_incendio c
      LEFT JOIN ubicaciones u ON c.ubicacion_id = u.id
      ORDER BY c.id DESC
    ";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /** Crear */
  public function store($data) {
    $stmt = $this->pdo->prepare("
      INSERT INTO cajas_contra_incendio 
      (item, ubicacion_id, mangueras, hacha_pico, llaves, vidrios, piton, observaciones, created_at, updated_at)
      VALUES 
      (:item, :ubicacion_id, :mangueras, :hacha_pico, :llaves, :vidrios, :piton, :observaciones, NOW(), NOW())
    ");
    $stmt->execute($data);
    header("Location: ../views/cajas.php");
    exit;
  }

  /** Actualizar */
  public function update($id, $data) {
    $stmt = $this->pdo->prepare("
      UPDATE cajas_contra_incendio SET
        item = :item,
        ubicacion_id = :ubicacion_id,
        mangueras = :mangueras,
        hacha_pico = :hacha_pico,
        llaves = :llaves,
        vidrios = :vidrios,
        piton = :piton,
        observaciones = :observaciones,
        updated_at = NOW()
      WHERE id = :id
    ");
    $data['id'] = $id;
    $stmt->execute($data);
    header("Location: ../views/cajas.php");
    exit;
  }

  /** Eliminar */
  public function destroy($id) {
    $stmt = $this->pdo->prepare("DELETE FROM cajas_contra_incendio WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ../views/cajas.php");
    exit;
  }
}

/* ---------------------- EJECUCIÓN CRUD ---------------------- */
$controller = new CajasController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  $data = [
    'item' => $_POST['item'] ?? null,
    'ubicacion_id' => $_POST['ubicacion_id'] ?? null,
    'mangueras' => $_POST['mangueras'] ?? null,
    'hacha_pico' => $_POST['hacha_pico'] ?? null,
    'llaves' => $_POST['llaves'] ?? null,
    'vidrios' => $_POST['vidrios'] ?? null,
    'piton' => $_POST['piton'] ?? null,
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
