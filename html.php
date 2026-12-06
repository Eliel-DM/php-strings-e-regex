<?php
$nome = 'cam" /> <script>alert("teste"); </script>';
?>

<input type="text" name="nome" <?php echo htmlentities($nome); ?> />