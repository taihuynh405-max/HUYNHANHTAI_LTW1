<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAOPDO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Student
    {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return $this->mapRow($row);
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT * FROM students
                WHERE fullname LIKE :keyword
                ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":keyword", "%" . $keyword . "%", PDO::PARAM_STR);
        $stmt->execute();
        $students = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }

    public function existsCode(string $code, int $excludeId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM students
                WHERE studentcode = :code AND id <> :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":code" => $code, ":id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (:studentcode, :fullname, :phone, :gender)";
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ":studentcode" => $student->studentCode,
                ":fullname"    => $student->fullName,
                ":phone"       => $student->phone,
                ":gender"      => $student->gender,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = :studentcode,
                    fullname = :fullname,
                    phone = :phone,
                    gender = :gender
                WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ":studentcode" => $student->studentCode,
                ":fullname"    => $student->fullName,
                ":phone"       => $student->phone,
                ":gender"      => $student->gender,
                ":id"          => $student->id,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
