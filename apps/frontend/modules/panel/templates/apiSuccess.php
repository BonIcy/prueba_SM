<h1>Personajes de Rick & Morty</h1>

<form method="get">

    <input
        type="text"
        name="search"
        placeholder="Buscar personaje..."
        value="<?php echo htmlspecialchars($search); ?>">

    <input type="submit" value="Buscar">

</form>

<br>

<?php if(count($launches)): ?>

<div class="cards">

<?php foreach($launches as $personaje): ?>

<div class="card">

    <img src="<?php echo $personaje['image']; ?>">

    <h2><?php echo $personaje['name']; ?></h2>

    <p>

        <strong>Estado:</strong>

        <?php echo $personaje['status']; ?>

    </p>

    <p>

        <strong>Especie:</strong>

        <?php echo $personaje['species']; ?>

    </p>

    <p>

        <strong>Género:</strong>

        <?php echo $personaje['gender']; ?>

    </p>

    <p>

        <strong>Origen:</strong>

        <?php echo $personaje['origin']['name']; ?>

    </p>

</div>

<?php endforeach; ?>

</div>

<br>

<div class="pagination">

<?php for($i=1;$i<=$totalPages;$i++): ?>

    <?php if($i==$currentPage): ?>

        <strong><?php echo $i; ?></strong>

    <?php else: ?>

        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

            <?php echo $i; ?>

        </a>

    <?php endif; ?>

<?php endfor; ?>

</div>

<?php else: ?>

<p>No se encontraron personajes.</p>

<?php endif; ?>