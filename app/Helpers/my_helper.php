<?php

function pre($data) {
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

function is_controller($controller) {
    return class_basename(service('router')->controllerName()) == $controller;
}

