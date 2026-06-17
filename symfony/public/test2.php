<?php
echo extension_loaded('pdo_sqlite') ? 'pdo_sqlite: YES' : 'pdo_sqlite: NO';
echo '<br>';
echo extension_loaded('sqlite3') ? 'sqlite3: YES' : 'sqlite3: NO';
echo '<br>';
print_r(PDO::getAvailableDrivers());