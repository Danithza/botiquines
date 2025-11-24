<?php
require_once __DIR__ . '/../config/db.php';

class ExtintoresController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  // =========================
  // LISTAR EXTINTORES
  // =========================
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

  // =========================
  // CREAR EXTINTOR
  // =========================
  public function store($data) {
    try {
      $stmt = $this->pdo->prepare("
        INSERT INTO extintores 
        (item, categoria, ubicacion_id, extintor_tipo_id, recargado, fecha_recarga, fecha_vencimiento, responsable, estado, observaciones, created_at, updated_at)
        VALUES 
        (:item, :categoria, :ubicacion_id, :extintor_tipo_id, :recargado, :fecha_recarga, :fecha_vencimiento, :responsable, :estado, :observaciones, NOW(), NOW())
      ");
      $stmt->execute($data);
      header("Location: ../views/administrativos.php");
      exit;
    } catch (PDOException $e) {
      die("Error al guardar extintor: " . $e->getMessage());
    }
  }

  // =========================
  // ACTUALIZAR EXTINTOR
  // =========================
  public function update($id, $data) {
    try {
      // Eliminamos 'categoria' si viene del formulario, ya que no se actualiza aquí
      if (isset($data['categoria'])) {
        unset($data['categoria']);
      }

      $sql = "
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
      ";

      $stmt = $this->pdo->prepare($sql);

      // Añadimos el ID al array para poder usarlo en el WHERE
      $data['id'] = $id;

      $stmt->execute($data);

      header("Location: ../views/administrativos.php");
      exit;
    } catch (PDOException $e) {
      die("Error al actualizar extintor: " . $e->getMessage());
    }
  }

  // =========================
  // ELIMINAR EXTINTOR
  // =========================
  public function destroy($id) {
    try {
      $stmt = $this->pdo->prepare("DELETE FROM extintores WHERE id = ?");
      $stmt->execute([$id]);
      header("Location: ../views/administrativos.php");
      exit;
    } catch (PDOException $e) {
      die("Error al eliminar extintor: " . $e->getMessage());
    }
  }
}

// =====================================================
// CONTROL DE ACCIONES POST
// =====================================================
$controller = new ExtintoresController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if (in_array($action, ['create', 'update'])) {

    // Normalizamos el campo 'recargado'
    $recargado = isset($_POST['recargado']) && 
                ($_POST['recargado'] == '1' || strtolower($_POST['recargado']) == 'sí') 
                ? 1 : 0;

    // Datos comunes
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
    } elseif ($action === 'update') {
      $id = $_POST['id'] ?? null;
      if ($id) {
        $controller->update($id, $data);
      } else {
        die("Error: ID no proporcionado para actualización.");
      }
    }

  } elseif ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    if ($id) $controller->destroy($id);
  }

} elseif (isset($_GET['delete'])) {
  $controller->destroy($_GET['delete']);
}
