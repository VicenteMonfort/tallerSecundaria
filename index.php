<?php
$host = 'db'; 
$dbname = 'daw_social';
$username = 'root';
$password = 'test';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error crítico de conexión a la cocina (servidor): " . $e->getMessage());
}

// ¿Qué perfil queremos ver? (Método GET)
$perfil_actual_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Acción 1: Procesar el botón de Like
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'like') {
    $id_dar_like = (int)$_POST['perfil_id'];
    $stmt = $pdo->prepare("UPDATE perfil SET likes = likes + 1 WHERE id = :id");
    $stmt->execute(['id' => $id_dar_like]);
    
    header("Location: index.php?id=" . $id_dar_like);
    exit;
}

// Acción 2: Procesar un nuevo comentario (¡MODIFICADO!)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'comentar') {
    $nuevo_comentario = trim($_POST['comentario']);
    $id_perfil_comentario = (int)$_POST['perfil_id']; // Sabemos en qué perfil estamos
    
    if (!empty($nuevo_comentario)) {
        // Guardamos el comentario asociándolo al perfil_id actual
        $stmt = $pdo->prepare("INSERT INTO comentarios (perfil_id, texto) VALUES (:perfil_id, :texto)");
        $stmt->execute([
            'perfil_id' => $id_perfil_comentario, 
            'texto' => $nuevo_comentario
        ]);
    }
    header("Location: index.php?id=" . $id_perfil_comentario);
    exit;
}

// --- CONSULTAS PREPARADAS AL SERVIDOR ---

// 1. Traemos el perfil específico de la URL
$stmt_perfil = $pdo->prepare("SELECT * FROM perfil WHERE id = :id");
$stmt_perfil->execute(['id' => $perfil_actual_id]);
$perfil = $stmt_perfil->fetch(PDO::FETCH_ASSOC);

if (!$perfil) {
    $perfil_actual_id = 1;
    $stmt_perfil->execute(['id' => $perfil_actual_id]);
    $perfil = $stmt_perfil->fetch(PDO::FETCH_ASSOC);
}

// 2. Traemos SOLO los comentarios de este perfil (¡MODIFICADO!)
$stmt_comentarios = $pdo->prepare("SELECT * FROM comentarios WHERE perfil_id = :perfil_id ORDER BY creado_en DESC");
$stmt_comentarios->execute(['perfil_id' => $perfil_actual_id]);
$comentarios = $stmt_comentarios->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller DAW - Mi Primera Web Dinámica</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>"></head>
<body>

    <nav class="selector-perfiles">
        <a href="index.php?id=1" class="<?php echo $perfil_actual_id === 1 ? 'activo' : ''; ?>">Perfil 1</a>
        <a href="index.php?id=2" class="<?php echo $perfil_actual_id === 2 ? 'activo' : ''; ?>">Perfil 2</a>
        <a href="index.php?id=3" class="<?php echo $perfil_actual_id === 3 ? 'activo' : ''; ?>">Perfil 3</a>
    </nav>

    <main class="card-perfil tema-perfil-<?php echo $perfil['id']; ?>">
        <header class="header-perfil">
            <img class="avatar" src="https://images.unsplash.com/photo-1618401471353-b98afee0b2eb?w=150" alt="Avatar">
            <h1 class="username"><?php echo htmlspecialchars($perfil['username']); ?>
            <!-- Reto 7:  Vamos a poner iconos dependiendo del perfil. Completa... -->
            <?php if ($perfil['id'] == 1): ?>
                👑
            <?php endif; ?>
        
            </h1>

            <p class="bio"><?php echo htmlspecialchars($perfil['biografia']); ?></p>
        </header>

        <section class="interaccion">
            <form method="POST" action="index.php">
                <input type="hidden" name="action" value="like">
                <input type="hidden" name="perfil_id" value="<?php echo $perfil['id']; ?>">
                <button type="submit" class="btn-like">
                    ❤️ <span class="contador"><?php echo $perfil['likes']; ?></span> Likes
                </button>
            </form>
        </section>

        <section class="muro-comentarios">
            <h3>Muro de comentarios de <?php echo htmlspecialchars($perfil['username']); ?></h3>
            
            <form method="POST" action="index.php" class="form-comentario">
                <input type="hidden" name="action" value="comentar">
                <input type="hidden" name="perfil_id" value="<?php echo $perfil['id']; ?>">
                <input type="text" name="comentario" placeholder="Escribe algo en su muro..." required>
                <button type="submit">Publicar</button>
            </form>

            <div class="lista-comentarios">
                <?php if (empty($comentarios)): ?>
                    <p class="sin-comentarios">¡Nadie ha comentado en este perfil aún! Sé el primero.</p>
                <?php else: ?>
                    <?php foreach ($comentarios as $com): ?>
                        <div class="comentario-item">
                            <p><?php echo htmlspecialchars($com['texto']); ?></p>
                            <span class="fecha"><?php echo $com['creado_en']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>

</body>
</html>