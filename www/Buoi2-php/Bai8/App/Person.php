<?php
namespace App; 

class Person {
    public $name, $age;
    public function __construct($n, $a) { 
        $this->name = $n; 
        $this->age = $a; 
    }
}
?>