<?php
if (!empty($selectbox)) {
  foreach ($selectbox as $k => $v) {
    echo utf8_encode("<option value='$v'>$k</option>");
  }
}
?>
