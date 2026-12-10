<?php
    class Student {
        public function __construct(
            public string $id,
            public string $name,
            public int $age
        ) {
            if ($age < 0) {
                throw new InvalidArgumentException("Age invalid.");
            }
        }
    }

    $student1 = new Student("SV001", "Nguyen Van A", 20);
    echo "Sinh viên này có mã: " . $student1->id . ", Tên là: " . $student1->name . ", và có độ tuổi: " . $student1->age;
    