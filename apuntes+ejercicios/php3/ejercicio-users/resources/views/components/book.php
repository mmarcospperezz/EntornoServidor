<div class="form-container">
    <form method="post" action="<?=$_SERVER["PHP_SELF"]?>" id="bookForm">
    <h2>Registro de Libro</h2>

    <div class="form-group">
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" placeholder="123456789X" required>
       
    </div>

    <div class="form-group">
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="title" placeholder="Titulo" required>
    </div>

    <div class="form-group">
        <label for="author">Autoría:</label>
        <input type="text" id="author" name="author" placeholder="Autor del Libro" required>
    </div>

    <div class="form-group">
        <label for="paginas">Número de Páginas:</label>
        <input type="number" id="paginas" name="pages" min="0">
    </div>

    <div class="checkbox-group">
        <p>Género(s):</p>

        <input type="checkbox" id="novela" name="genero[]" value="Novela">
        <label for="novela">Novela</label><br>

        <input type="checkbox" id="poesia" name="genero[]" value="Poesía">
        <label for="poesia">Poesía</label><br>

        <input type="checkbox" id="teatro" name="genero[]" value="Teatro">
        <label for="teatro">Teatro</label><br>
    </div>
    <div class="checkbox-group">
        <input type="checkbox" id="ensayo" name="genero[]" value="Ensayo">
        <label for="ensayo">Ensayo</label><br>

        <input type="checkbox" id="otros" name="genero[]" value="Otros">
        <label for="otros">Otros</label><br>
    </div>

    <button type="submit" name="enviar">Registrar Libro</button>
</form>
</div>