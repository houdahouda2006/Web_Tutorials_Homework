<?php

$items = array("HTML", "CSS", "JavaScript", "PHP", "jQuery");

$keyword = isset($_POST['search']) ? $_POST['search'] : '';

foreach ($items as $item) {
    if (stripos($item, $keyword) !== false) {
        echo "<p>" . htmlspecialchars($item) . "</p>";
    }
}

?>
