<div class="area-acciones">
  <a class="boton-ghost" href="/catalogo_peliculas/peliculas/listar.php">Volver</a>
</div>
<div class="card">
  <form method="post" enctype="multipart/form-data">
    <label>Título</label>
    <input type="text" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
    <label>Sinopsis</label>
    <textarea name="sinopsis" required><?php echo htmlspecialchars($sinopsis); ?></textarea>
    <label>Año</label>
    <input type="number" name="anio" min="1888" max="2100" value="<?php echo htmlspecialchars($anio); ?>" required>
    <label>Género</label>
    <select name="id_genero" required>
      <option value="">-- Seleccionar --</option>
      <?php foreach($generos as $g): ?>
        <option value="<?php echo $g['id_genero']; ?>" <?php if ($g['id_genero']==$id_genero) echo 'selected'; ?>><?php echo htmlspecialchars($g['nombre']); ?></option>
      <?php endforeach; ?>
    </select>
    <label>Cartel</label>
    <?php if (!empty($cartel_actual) && file_exists(__DIR__ . '/../imagenes/' . $cartel_actual)): ?>
      <img class="cartel" src="/catalogo_peliculas/imagenes/<?php echo $cartel_actual; ?>" alt="cartel"><br>
    <?php endif; ?>
    <input type="file" name="cartel" accept="image/*">
    <div class="acciones-form">
      <button class="boton-guardar">Guardar</button>
      <a class="boton-cancelar" href="/catalogo_peliculas/peliculas/listar.php">Cancelar</a>
    </div>
  </form>
</div>
