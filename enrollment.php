<?php
    class Course {
        private $title;
        private $fee;

        public function __construct($title, $fee = 1450) {
            $this->title = $title;
            $this->fee = $fee;
        }

        public function getTitle() {
            return $this->title;
        }

        public function getFee() {
            return $this->fee;
        }
    }

    class Student {
        // attributes
        private $name;
        private array $enrollment = [];  // elements will be objects of class Course


        // getters
        public function __construct($name) {
            $this->name = $name;
        }

        public function getName(){
            return 'Student: ' . $this->name . PHP_EOL;
        }

        public function getEnrollment(){
            return $this->enrollment;
        }


        // methods
        public function showCourses() {
            echo 'Enrolled Courses:' . PHP_EOL;
            foreach ($this->enrollment as $e) {
                echo $e->getTitle() . ' (₱' . number_format($e->getFee()) . ')' . PHP_EOL;
            }
        }

        public function addCourse(Course $course) {
            $this->enrollment[] = $course;
            return '...Added: ' . $course->getTitle() . PHP_EOL;
        }

        public function dropCourse($course) {

            $enrolledCourse = $this->getEnrollment();

            foreach ($enrolledCourse as $i => $c) {
                if ($c->getTitle() === $course) {
                    unset($this->enrollment[$i]);
                    return '...Dropped: ' . $course . PHP_EOL;
                }
            }
            return 'COURSE <' . $course . '> NOT FOUND IN ENROLLMENT' . PHP_EOL;
        }

        public function getTotalFees() {

            $totalFee = 0;
            $enrolledCourse = $this->getEnrollment();

            foreach ($enrolledCourse as $i => $c) {
                $totalFee += $c->getFee();
            }

            return 'Total Fees: ₱' . number_format($totalFee) . PHP_EOL;
        }
    }

    
    $obj1 = new Student('John Doe');
    echo $obj1->getName();
    echo $obj1->addCourse(new Course('Math', 1234));
    echo $obj1->addCourse(new Course('Science'));
    echo $obj1->addCourse(new Course('History', 6789));
    echo $obj1->dropCourse('Math');
    echo PHP_EOL;
    echo $obj1->showCourses();
    echo $obj1->getTotalFees();

    echo PHP_EOL;
    echo PHP_EOL;

    $obj2 = new Student('Jane Smith');
    echo $obj2->getName();
    echo $obj2->addCourse(new Course('Ethics', 1234));
    echo $obj2->addCourse(new Course('Arts'));
    echo $obj2->addCourse(new Course('Music', 4567));
    echo $obj2->dropCourse('Ethics');
    echo PHP_EOL;
    echo $obj2->showCourses();
    echo $obj2->getTotalFees();
?>