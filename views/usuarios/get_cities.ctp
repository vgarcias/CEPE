<div class="input select required"><label for="UsuarioCiudadId">Ciudad</label><select name="data[Usuario][ciudad_id]" id="UsuarioCiudadId">
<?php 
foreach($selectbox as $option) 
	//echo $option['ciudad_id'];
	echo '<option value="'.$option['estado_id'].'">'.$option.'</option>'."\n";
?> 
</select></div>