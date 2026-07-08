<?php
namespace App;

class Student extends Person {
    public $studentID;
    
    public function __construct($n, $a, $id) {
        parent::__construct($n, $a);
        $this->studentID = $id;
    }
    
    public function info() {
        echo " <b>Sinh viên:</b> {$this->name} | <b>Tuổi:</b> {$this->age} | <b>MSSV:</b> {$this->studentID}<br>";
    }
}
?>