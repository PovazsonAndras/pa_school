<?php

class ClassModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT id, grade, letter, year FROM classes ORDER BY year DESC, grade, letter");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }  

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($grade,$letter,$year)
    {
        $stmt = $this->pdo->prepare("INSERT INTO classes (grade, letter, year)
        VALUES (:grade, :letter, :year)");
        $stmt->execute([
            'grade'  => $grade,
            'letter' => $letter,
            'year'   => $year
        ]);
    }

    public function update($id,$grade, $letter, $year)
    {
        $stmt = $this->pdo->prepare("UPDATE classes SET grade = :grade,letter = :letter,year = :year WHERE id = :id");
        $stmt->execute([
            'grade'  => $grade,
            'letter' => $letter,
            'year'   => $year,
            'id'     => $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM classes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function getByYear(int $year): array
    {
        $stmt = $this->pdo->prepare("SELECT id, grade, letter FROM classes WHERE year = ?");
        $stmt->execute([$year]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
