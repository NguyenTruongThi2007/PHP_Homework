<?php
    class Car {
        
    public $mausac;
    public $tocdo;

    function chay(): void {
        echo "Xe đang chạy với tốc độ: " . $this->tocdo . " km/h";
    }

    function dung(): void {
        echo "Xe đã dừng lại.";
    }
}
$car1 = new Car();
$car1->mausac = "Đỏ";
$car1->tocdo = 100;
$car1->chay();
?>