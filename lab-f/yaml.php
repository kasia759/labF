<?php
// I:\ptw\lab-f\yaml.php

$data = [
    'name' => 'Katarzyna Bronk',
    'index' => '53535',
    'date' => date(DATE_ATOM),
];

$yaml = yaml_emit($data);

echo $yaml;