<?php
header('Content-Type: application/json; charset=utf-8');

// Sample student records.
// Replace these sample details with your class records if your teacher provides them.
$students = [
    ["id" => 1, "student_number" => "2026-0001", "full_name" => "Juan Dela Cruz", "course" => "BSIT", "year_level" => "2nd Year"],
    ["id" => 2, "student_number" => "2026-0002", "full_name" => "Maria Santos", "course" => "BSIT", "year_level" => "2nd Year"],
    ["id" => 3, "student_number" => "2026-0003", "full_name" => "Pedro Reyes", "course" => "BSCS", "year_level" => "1st Year"],
    ["id" => 4, "student_number" => "2026-0004", "full_name" => "Ana Garcia", "course" => "BSIT", "year_level" => "3rd Year"],
    ["id" => 5, "student_number" => "2026-0005", "full_name" => "Mark Flores", "course" => "BSIS", "year_level" => "2nd Year"]
];

echo json_encode($students, JSON_PRETTY_PRINT);
?>
