<?php
if (!empty($options)) {
  foreach ($options as $k => $v) {
    echo utf8_encode("<option value='$k'>$v</option>");
  }
}
?>