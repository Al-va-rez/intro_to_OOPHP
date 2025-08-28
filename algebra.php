<?php
    class QuadraticEquation {
        // attributes
        private $attr_Coefficient_A;
        private $attr_Coefficient_B;
        private $attr_Coefficient_C;


        // constructor
        public function __construct($a, $b, $c) {
            $this->attr_Coefficient_A = $a;
            $this->attr_Coefficient_B = $b;
            $this->attr_Coefficient_C = $c;
        }


        // getters
        public function getA() {
            return $this->attr_Coefficient_A;
        }
        public function getB() {
            return $this->attr_Coefficient_B;
        }
        public function getC() {
            return $this->attr_Coefficient_C;
        }


        // methods
        public function showEquation() {
            return 'Equation: ' . $this->getA() . 'x^2 + ' . $this->getB() . 'x + ' . $this->getC() . ' = 0';
        }
        public function getDiscriminant() {
            return ($this->getB() ** 2) - (4 * $this->getA() * $this->getC());
        }

        public function getRoot1() {
            return ((-$this->getB()) + (sqrt($this->getDiscriminant()))) / (2 * $this->getA());
        }

        public function getRoot2() {
            return ((-$this->getB()) - (sqrt($this->getDiscriminant()))) / (2 * $this->getA());
        }
    }

    $obj1 = new QuadraticEquation(1, 5, 6);
    echo $obj1->showEquation() . "\n";
    echo 'Root 1: ' . $obj1->getRoot1() . "\n";
    echo 'Root 2: ' . $obj1->getRoot2() . "\n";

    $obj2 = new QuadraticEquation(2, 1, -3);
    echo $obj2->showEquation() . "\n";
    echo 'Root 1: ' . $obj2->getRoot1() . "\n";
    echo 'Root 2: ' . $obj2->getRoot2() . "\n";
?>