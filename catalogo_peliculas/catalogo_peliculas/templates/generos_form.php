<div class="area-acciones">
  <a class="boton-ghost" href="/catalogo_peliculas/generos/listar.php">Volver</a>
</div>
<div class="card">
  <form method="post">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
    <div class="acciones-form">
      <button class="boton-guardar">Guardar</button>
      <a class="boton-cancelar" href="/catalogo_peliculas/generos/listar.php">Cancelar</a>
    </div>
  </form>
</div>
