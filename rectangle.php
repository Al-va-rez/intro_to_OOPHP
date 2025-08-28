<?php
    class Rectangle {
        // attributes
        public $attr_Width;
        public $attr_Height;


        // constructor
        public function __construct($width = 1.00, $height = 1.00) {
            $this->attr_Width = $width;
            $this->attr_Height = $height;
        }


        // methods
        public function showDimenstions() {
            return 'Rectangle: l = ' . $this->attr_Width . '; w = ' . $this->attr_Height;
        }

        public function getArea() {
            return $this->attr_Width * $this->attr_Height;
        }

        public function getPerimeter() {
            return 2 * ($this->attr_Width + $this->attr_Height);
        }
    }

    $obj1 = new Rectangle(4.2, 40.5);
    echo $obj1->showDimenstions() . "\n";
    echo 'Area: ' .  $obj1->getArea() . "\n";
    echo 'Perimeter: ' . $obj1->getPerimeter() . "\n";

    echo "\n";

    $obj2 = new Rectangle(6.7, 9.8);
    echo $obj2->showDimenstions() . "\n";
    echo 'Area: ' .  $obj2->getArea() . "\n";
    echo 'Perimeter: ' . $obj2->getPerimeter() . "\n";

    echo "\n";

    $obj3 = new Rectangle();
    echo $obj3->showDimenstions() . "\n";
    echo 'Area: ' .  $obj3->getArea() . "\n";
    echo 'Perimeter: ' . $obj3->getPerimeter() . "\n";
?>