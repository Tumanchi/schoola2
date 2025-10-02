<?php
// Счётчик посещений
$visitCounter = 0;
if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int)$_COOKIE['visitCounter'];
}
$visitCounter++;

// Последнее посещение
$lastVisit = "";
if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date('d-m-Y H:i:s', $_COOKIE['lastVisit']);
}

// Установка куков один раз в день
if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('visitCounter', $visitCounter, time() + 365*24*60*60);
    setcookie('lastVisit', time(), time() + 365*24*60*60);
}
?>
