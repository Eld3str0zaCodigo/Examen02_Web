<div class="area-acciones">
  <a class="boton-ghost" href="/catalogo_peliculas/index.php">Inicio</a>
  <a class="boton-guardar" href="/catalogo_peliculas/peliculas/agregar.php">Agregar Película</a>
</div>
<div class="card">
  <table>
    <thead>
      <tr><th>ID</th><th>Título</th><th>Año</th><th>Género</th><th>Cartel</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php if (!empty($peliculas)): foreach($peliculas as $p): ?>
      <tr>
        <td><?php echo $p['id_pelicula']; ?></td>
        <td><?php echo htmlspecialchars($p['titulo']); ?></td>
        <td><?php echo $p['anio']; ?></td>
        <td><?php echo htmlspecialchars($p['genero']); ?></td>
        <td>
          <?php if (!empty($p['cartel']) && file_exists(__DIR__ . '/../imagenes/' . $p['cartel'])): ?>
            <img class="cartel" src="/catalogo_peliculas/imagenes/<?php echo $p['cartel']; ?>" alt="cartel">
          <?php else: ?>
            Sin imagen
          <?php endif; ?>
        </td>
        <td>
          <a class="boton-opcion" href="/catalogo_peliculas/peliculas/editar.php?id=<?php echo $p['id_pelicula']; ?>">Editar</a>
          <a class="boton-eliminar" href="/catalogo_peliculas/peliculas/eliminar.php?id=<?php echo $p['id_pelicula']; ?>" onclick="return confirm('Eliminar película?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="6">No hay películas.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
