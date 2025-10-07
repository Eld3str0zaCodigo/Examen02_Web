<div class="area-acciones">
  <a class="boton-ghost" href="/catalogo_peliculas/index.php">Inicio</a>
  <a class="boton-guardar" href="/catalogo_peliculas/generos/agregar.php">Agregar Género</a>
</div>
<div class="card">
  <table>
    <thead>
      <tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php if (!empty($generos)): foreach($generos as $g): ?>
      <tr>
        <td><?php echo $g['id_genero']; ?></td>
        <td><?php echo htmlspecialchars($g['nombre']); ?></td>
        <td>
          <a class="boton-opcion" href="/catalogo_peliculas/generos/editar.php?id=<?php echo $g['id_genero']; ?>">Editar</a>
          <a class="boton-eliminar" href="/catalogo_peliculas/generos/eliminar.php?id=<?php echo $g['id_genero']; ?>" onclick="return confirm('Eliminar género?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="3">No hay géneros.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
